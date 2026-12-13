<x-layouts.app title="Log in">
    <div class="flex min-h-[60vh] items-center justify-center">
        <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-6 text-center text-2xl font-bold text-gray-900">Log in</h1>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <button type="submit"
                        class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Log in</button>
                <p class="mt-4 text-center text-sm text-gray-600">
                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Create an account</a>
                </p>
            </form>
        </div>
    </div>
</x-layouts.app>
