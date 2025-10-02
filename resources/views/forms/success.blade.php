<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Received</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" />
</head>
<body class="bg-gray-50">
<div class="max-w-xl mx-auto px-4 py-16">
    <div class="bg-white rounded-xl shadow p-8 text-center">
        <div class="text-green-600 text-5xl mb-4">✔</div>
        <h1 class="text-2xl font-bold mb-2">Thank you!</h1>
        <p class="text-gray-600">Your response for "{{ $form->title }}" has been submitted successfully.</p>
        @if(!empty($sri))
            <div class="mt-4 inline-flex items-center px-3 py-2 rounded-lg bg-green-50 text-green-700 border border-green-200">
                <span class="font-semibold mr-2">Your SRI:</span>
                <span class="font-mono">{{ $sri }}</span>
            </div>
        @endif
        <div class="mt-6">
            <a href="{{ route('forms.show', ['slug' => $form->slug]) }}" class="text-blue-600 hover:underline">Submit another response</a>
        </div>
    </div>
    <div class="text-center mt-6">
        <a href="{{ url('/') }}" class="text-gray-600 hover:underline">Back to Home</a>
        @auth
            <span class="mx-2 text-gray-400">•</span>
            <a href="{{ route('admin.form-management') }}" class="text-gray-600 hover:underline">Manage forms</a>
        @endauth
    </div>
</div>
</body>
</html>
