<x-app-layout>
    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-t-4 border-indigo-600 text-center">
                
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Security Verification</h2>
                <p class="text-gray-600 mb-6">
                    We've sent a 6-digit verification code to your registered email address. 
                    Please enter it below to access your official ballot.
                </p>

                @if (session('error'))
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm font-semibold">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm font-semibold">{{ session('success') }}</div>
                @endif

                <form action="{{ route('elections.otp.verify', $election->id) }}" method="POST">
                    @csrf
                    <input type="text" name="otp" maxlength="6" class="w-full text-center text-3xl tracking-widest font-bold py-3 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mb-4" placeholder="••••••" required autofocus>
                    
                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded hover:bg-indigo-700 transition">
                        Verify & Access Ballot
                    </button>
                </form>

                <form action="{{ route('elections.otp.resend', $election->id) }}" method="POST" class="mt-6">
                    @csrf
                    <p class="text-sm text-gray-500">
                        Didn't receive the code? 
                        <button type="submit" class="text-indigo-600 font-bold hover:underline">Resend Code</button>
                    </p>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>