
<x-layouts.app title="Login">

    <div class="max-w-md mx-auto mt-8">

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-8">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">
                    Welcome Back
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Login to your Training Institute account.
                </p>
            </div>

            <form action="/login" method="POST">

                @csrf

                <div class="mb-5">

                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border border-gray-300 rounded-md px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        placeholder="Enter your email"
                    >

                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-6">

                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full border border-gray-300 rounded-md px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        placeholder="Enter your password"
                    >

                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-md font-medium hover:bg-blue-700 transition cursor-pointer">
                    Login
                </button>

            </form>

            <p class="text-center text-sm text-gray-600 mt-6">
                Don't have an account?

                <a href="/register" class="text-blue-600 font-medium hover:underline">
                    Register
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
