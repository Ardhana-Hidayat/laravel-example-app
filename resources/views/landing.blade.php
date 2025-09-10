<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel + Tailwind v4</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<div class="flex flex-col items-center gap-6 text-center pt-48">
        <h1 class="text-4xl font-bold text-blue-400">{{ $message }}</h1>

        <div class="w-[400px] h-[300px]">
            <iframe src="https://jumpshare.com/embed/kEWNjmqP8RlgEn43RJ4Y"
                    class="w-full h-full"
                    frameborder="0"
                    allowfullscreen></iframe>
        </div>
    </div>
</html>