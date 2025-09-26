<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $memory->title }} - MemoWindow</title>
    <meta name="description" content="Listen to {{ $memory->title }} - A beautiful voice memory preserved with MemoWindow">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- QR Code Library -->
    <script src="https://cdn.jsdelivr.net/gh/davidshimjs/qrcodejs/qrcode.min.js"></script>
    
    <style>
        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .waveform-container {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .audio-player {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .play-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .play-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }
        
        .qr-code-container {
            background: white;
            border-radius: 15px;
            padding: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-4xl w-full">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">{{ $memory->title }}</h1>
            <p class="text-white/80 text-lg">A beautiful voice memory preserved with MemoWindow</p>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Waveform Image -->
            <div class="waveform-container">
                @if($memory->image_url)
                    <img src="{{ $memory->image_url }}" 
                         alt="{{ $memory->title }} waveform" 
                         class="w-full h-auto rounded-lg shadow-lg">
                @else
                    <div class="w-full h-64 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-waveform-lines text-white text-4xl"></i>
                    </div>
                @endif
            </div>

            <!-- Audio Player & Info -->
            <div class="space-y-6">
                <!-- Audio Player -->
                <div class="audio-player">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Listen to the Memory</h3>
                    
                    @if($memory->audio_url)
                        <audio id="audioPlayer" controls class="w-full mb-4">
                            <source src="{{ $memory->audio_url }}" type="audio/mpeg">
                            <source src="{{ $memory->audio_url }}" type="audio/wav">
                            <source src="{{ $memory->audio_url }}" type="audio/webm">
                            Your browser does not support the audio element.
                        </audio>
                        
                        <div class="flex justify-center">
                            <button id="playBtn" class="play-button text-white px-8 py-3 rounded-full font-semibold text-lg">
                                <i class="fas fa-play mr-2"></i>
                                <span id="playBtnText">Play Memory</span>
                            </button>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-3"></i>
                            <p class="text-gray-600">Audio file not available</p>
                        </div>
                    @endif
                </div>

                <!-- Memory Info -->
                <div class="audio-player">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Memory Details</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Title:</span>
                            <span class="font-semibold">{{ $memory->title }}</span>
                        </div>
                        
                        @if($memory->formatted_duration)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold">{{ $memory->formatted_duration }}</span>
                            </div>
                        @endif
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Plays:</span>
                            <span class="font-semibold">{{ number_format($memory->play_count) }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-semibold">{{ $memory->created_at->format('M j, Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- QR Code -->
                <div class="audio-player">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Share This Memory</h3>
                    
                    <div class="text-center">
                        <div id="qrcode" class="qr-code-container inline-block mb-4"></div>
                        <p class="text-sm text-gray-600 mb-4">Scan to share this memory</p>
                        
                        <div class="space-y-2">
                            <button id="copyLinkBtn" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-copy mr-2"></i> Copy Link
                            </button>
                            
                            <button id="shareBtn" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors">
                                <i class="fas fa-share mr-2"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-white/60">
                Created with <i class="fas fa-heart text-red-400"></i> using 
                <a href="{{ url('/') }}" class="text-white hover:text-white/80 underline">MemoWindow</a>
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const audioPlayer = document.getElementById('audioPlayer');
            const playBtn = document.getElementById('playBtn');
            const playBtnText = document.getElementById('playBtnText');
            const copyLinkBtn = document.getElementById('copyLinkBtn');
            const shareBtn = document.getElementById('shareBtn');
            
            let isPlaying = false;

            // Audio player controls
            if (audioPlayer && playBtn) {
                playBtn.addEventListener('click', function() {
                    if (isPlaying) {
                        audioPlayer.pause();
                        playBtnText.textContent = 'Play Memory';
                        playBtn.innerHTML = '<i class="fas fa-play mr-2"></i>Play Memory';
                        isPlaying = false;
                    } else {
                        audioPlayer.play();
                        playBtnText.textContent = 'Pause Memory';
                        playBtn.innerHTML = '<i class="fas fa-pause mr-2"></i>Pause Memory';
                        isPlaying = true;
                    }
                });

                audioPlayer.addEventListener('ended', function() {
                    playBtnText.textContent = 'Play Memory';
                    playBtn.innerHTML = '<i class="fas fa-play mr-2"></i>Play Memory';
                    isPlaying = false;
                });
            }

            // Generate QR Code
            const currentUrl = window.location.href;
            new QRCode(document.getElementById("qrcode"), {
                text: currentUrl,
                width: 150,
                height: 150,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });

            // Copy link functionality
            copyLinkBtn.addEventListener('click', function() {
                navigator.clipboard.writeText(currentUrl).then(function() {
                    copyLinkBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Copied!';
                    copyLinkBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                    copyLinkBtn.classList.add('bg-green-500');
                    
                    setTimeout(function() {
                        copyLinkBtn.innerHTML = '<i class="fas fa-copy mr-2"></i>Copy Link';
                        copyLinkBtn.classList.remove('bg-green-500');
                        copyLinkBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
                    }, 2000);
                });
            });

            // Share functionality
            shareBtn.addEventListener('click', function() {
                if (navigator.share) {
                    navigator.share({
                        title: '{{ $memory->title }} - MemoWindow',
                        text: 'Listen to this beautiful voice memory',
                        url: currentUrl
                    });
                } else {
                    // Fallback to copying link
                    navigator.clipboard.writeText(currentUrl).then(function() {
                        shareBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Link Copied!';
                        shareBtn.classList.remove('bg-green-500', 'hover:bg-green-600');
                        shareBtn.classList.add('bg-blue-500');
                        
                        setTimeout(function() {
                            shareBtn.innerHTML = '<i class="fas fa-share mr-2"></i>Share';
                            shareBtn.classList.remove('bg-blue-500');
                            shareBtn.classList.add('bg-green-500', 'hover:bg-green-600');
                        }, 2000);
                    });
                }
            });
        });
    </script>
</body>
</html>