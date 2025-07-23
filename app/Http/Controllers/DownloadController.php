<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function showForm()
    {
        return view('Download.download', [
            'videoUrl' => '',
            'videoInfo' => null,
        ]);
    }

   public function getvideo(Request $request)
{
    $request->validate([
        'youtubeUrl' => 'required|url',
    ]);

    $url = $request->input('youtubeUrl');

    $ytDlpPath = 'D:\\MY Projects\\FacebookTools\\yt-dlp\\yt-dlp.exe';

    // Run yt-dlp to get video info in JSON
    $command = "\"$ytDlpPath\" --no-warnings --skip-download --dump-single-json " . escapeshellarg($url);
    exec($command, $output, $returnVar);

    if ($returnVar !== 0) {
        return back()->withErrors(['youtubeUrl' => 'Failed to fetch video info.']);
    }

    $json = implode("\n", $output);
    $videoData = json_decode($json, true);

    if (!$videoData) {
        return back()->withErrors(['youtubeUrl' => 'Invalid video data received.']);
    }

    // Filter formats: mp4 only and has height
    $formats = [];
    foreach ($videoData['formats'] as $format) {
        if (
            isset($format['ext'], $format['height']) &&
            $format['ext'] === 'mp4'
        ) {
            $formats[] = [
                'quality' => $format['height'],
                'ext' => $format['ext'],
                'format_id' => $format['format_id'],
                'tag' => $format['format_note'] ?? null,
                'filesize' => isset($format['filesize']) ? round($format['filesize'] / (1024 * 1024), 2) . ' MB' : 'Unknown',
            ];
        }
    }

    // Sort formats by quality descending
    usort($formats, function ($a, $b) {
        return $b['quality'] <=> $a['quality'];
    });

    $videoInfo = [
        'title' => $videoData['title'] ?? 'Unknown title',
        'thumbnail' => $videoData['thumbnail'] ?? '',
        'duration' => gmdate("i:s", $videoData['duration'] ?? 0),
        'formats' => $formats,
    ];

    return view('Download.download', [
        'videoUrl' => $url,
        'videoInfo' => $videoInfo,
    ]);
}


    public function downloadVideo(Request $request)
    {
        $formatId = $request->query('format_id');
        $url = $request->query('url'); // Already decoded properly by Laravel


        if (!$formatId || !$url) {
            return response()->json(['error' => 'Missing parameters.'], 400);
        }

        $ytDlpPath = 'D:\\MY Projects\\FacebookTools\\yt-dlp\\yt-dlp.exe';

        // Build command
        $name = base_path("storage\\app\\public\\") . uniqid() . ".mp4";
        $command = "\"$ytDlpPath\" -f " . escapeshellarg($formatId) . " " . escapeshellarg($url) . " -o "
            . "\"$name\"";
        exec($command, $output, $status);

        // Execute command and log
        Log::info("Running yt-dlp command: $command");
        Log::info('yt-dlp output:', $output);
        Log::info('yt-dlp return code:', [$status]);

        if ($status !== 0 || empty($output)) {
            return response()->json([
                'error' => 'Video not found or unable to retrieve download link.',
                'output' => $output,
                'command' => $command
            ], 404);
        }


        if (!file_exists($name)) {
            abort(404, "File not found.");
        }

        return response()->download($name);
    }
}
