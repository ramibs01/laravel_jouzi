@props(['name', 'birthDate', 'class'])

<div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md">
    <h2 class="text-2xl font-bold text-center mb-6">
        Student Profile
    </h2>

    <p><b>Name:</b> {{ $name }}</p>
    <p><b>Birth Date:</b> {{ $birthDate }}</p>
    <p><b>Class:</b> {{ $class }}</p>
</div>
