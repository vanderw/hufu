<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - {{ $app->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">
    <div 
        x-data="{
            tab: 'login',
            payload: { email: '', password: '', app_id: {{ $app->id }} },
            loading: false,
            errorMsg: '',
            successToken: '',
            async submitAuth() {
                this.loading = true;
                this.errorMsg = '';
                this.successToken = '';
                try {
                    let endpoint = this.tab === 'login' ? '/api/login/login' : '/api/login/register';
                    let res = await fetch(endpoint, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(this.payload)
                    });
                    let data = await res.json();
                    if(data.code !== 0) {
                        this.errorMsg = data.msg || 'Authentication failed.';
                    } else {
                        this.successToken = data.data.token;
                        // On a real prod system, redirect back to target APP callback URI
                    }
                } catch (e) {
                    this.errorMsg = 'A network error occurred.';
                } finally {
                    this.loading = false;
                }
            }
        }"
        class="bg-white shadow-xl rounded-2xl w-full max-w-md p-8"
        style="display: none;" 
        x-show="true" 
    >
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900 border-b pb-4 mb-2">Welcome to <br><span class="text-indigo-600">{{ $app->name }}</span></h1>
            <p class="text-gray-500 text-sm">Please authenticate to continue.</p>
        </div>

        <!-- Success Token Display MVP Proof -->
        <template x-if="successToken">
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-md shadow-sm">
                <h3 class="text-green-800 font-bold mb-1">Authentication Success!</h3>
                <p class="text-green-700 text-xs mb-2">Your localized JWT is generated. In production, you would intercept this block natively and be redirected forward seamlessly:</p>
                <div class="bg-white border rounded p-3 text-xs text-gray-600 font-mono break-all leading-snug" x-text="successToken"></div>
            </div>
        </template>

        <template x-if="!successToken">
            <div>
                <!-- Error msg -->
                <div x-show="errorMsg" class="mb-4 text-red-600 text-sm bg-red-50 p-3 rounded-lg flex items-center" style="display: none;">
                    <span x-text="errorMsg"></span>
                </div>

                <!-- Tabs -->
                <div class="flex border-b border-gray-200 mb-6">
                    <button @click="tab = 'login'; errorMsg = ''" :class="tab === 'login' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="w-1/2 py-3 font-semibold text-center border-b-2 transition-colors duration-200">Sign In</button>
                    <button @click="tab = 'register'; errorMsg = ''" :class="tab === 'register' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="w-1/2 py-3 font-semibold text-center border-b-2 transition-colors duration-200">Sign Up</button>
                </div>

                <!-- Form -->
                <form @submit.prevent="submitAuth" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" x-model="payload.email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="you@example.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" x-model="payload.password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="••••••••">
                    </div>
                    
                    <button type="submit" :disabled="loading" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-lg shadow-md transition-colors duration-200 disabled:opacity-50">
                        <span x-show="!loading" x-text="tab === 'login' ? 'Sign In' : 'Create Account'"></span>
                        <span x-show="loading">Processing...</span>
                    </button>
                </form>

                <div class="mt-6 flex items-center justify-center space-x-2">
                    <div class="h-px bg-gray-200 w-full"></div>
                    <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">OR</span>
                    <div class="h-px bg-gray-200 w-full"></div>
                </div>

                <div class="mt-6">
                    <a href="/api/login/oauth/github?app_id={{ $app->id }}" class="flex items-center justify-center w-full bg-[#24292F] hover:bg-[#1b1f23] text-white font-medium py-2.5 px-4 rounded-lg shadow-md transition-colors duration-200">
                        <svg class="h-5 w-5 mr-3 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                        Continue with GitHub
                    </a>
                </div>
            </div>
        </template>
    </div>
</body>
</html>
