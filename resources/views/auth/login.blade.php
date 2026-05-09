<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Global Cyber Security Group</title>
    <meta name="description" content="Secure login to the GCSG Smart Licence & Support Management System.">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }

        .cyber-bg {
            background: linear-gradient(135deg, #040d1e 0%, #091836 40%, #0f2447 70%, #163055 100%);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* Animated grid pattern */
        .cyber-bg::before {
            content: '';
            position: absolute; inset: 0;
            background-image: 
                linear-gradient(rgba(34,211,238,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,211,238,0.05) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 20s linear infinite;
        }
        @keyframes gridMove {
            0% { transform: translateY(0); }
            100% { transform: translateY(60px); }
        }

        /* Glowing orbs */
        .orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); opacity: 0.15;
            animation: float 8s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .login-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
        }

        .input-field {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            color: white;
            transition: all 0.2s;
        }
        .input-field::placeholder { color: rgba(255,255,255,0.35); }
        .input-field:focus { 
            outline: none;
            border-color: rgba(34,211,238,0.5);
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(34,211,238,0.1);
        }

        .login-btn {
            background: linear-gradient(135deg, #22d3ee, #6366f1);
            border: none; border-radius: 10px;
            font-weight: 600; letter-spacing: 0.02em;
            transition: all 0.2s;
        }
        .login-btn:hover { 
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(34,211,238,0.3);
        }
        .login-btn:active { transform: translateY(0); }

        .feature-badge {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="cyber-bg flex items-center justify-center p-4">

    {{-- Orbs --}}
    <div class="orb w-96 h-96 bg-cyan-400" style="top:-100px; left:-100px;"></div>
    <div class="orb w-80 h-80 bg-indigo-600" style="bottom:-80px; right:-80px; animation-delay:4s;"></div>
    <div class="orb w-60 h-60 bg-blue-500" style="top:50%; left:10%; animation-delay:2s;"></div>

    <div class="relative z-10 w-full max-w-md">

        {{-- Brand header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 to-indigo-600 mb-4 shadow-2xl">
                <i class="bi bi-shield-fill-check text-white text-2xl"></i>
            </div>
            <h1 class="text-white font-bold text-2xl tracking-tight">Global Cyber Security Group</h1>
            <p class="text-white/40 text-sm mt-1">Smart Licence & Support Management System</p>
        </div>

        {{-- Login card --}}
        <div class="login-card p-8">
            <h2 class="text-white font-semibold text-lg mb-2">Welcome back</h2>
            <p class="text-white/40 text-sm mb-6">Sign in to your account to continue</p>

            @if($errors->any())
            <div class="mb-4 bg-red-500/10 border border-red-500/30 rounded-xl px-4 py-3">
                <div class="flex items-center gap-2 text-red-400 text-sm">
                    <i class="bi bi-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" x-data="{ loading: false }" @submit="loading = true">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label class="block text-white/60 text-xs font-medium mb-2 uppercase tracking-wider">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/30">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               placeholder="you@company.com" required autofocus
                               class="input-field w-full pl-10 pr-4 py-3 text-sm">
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-5" x-data="{ show: false }">
                    <label class="block text-white/60 text-xs font-medium mb-2 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/30">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input :type="show ? 'text' : 'password'" name="password" id="password"
                               placeholder="••••••••" required
                               class="input-field w-full pl-10 pr-12 py-3 text-sm">
                        <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-white/30 hover:text-white/60 transition-colors">
                            <i :class="show ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember me --}}
                <div class="flex items-center mb-6">
                    <input type="checkbox" name="remember" id="remember"
                           class="rounded border-white/20 bg-white/10 text-cyan-400">
                    <label for="remember" class="ml-2 text-white/50 text-sm">Keep me signed in</label>
                </div>

                {{-- Submit --}}
                <button type="submit" :disabled="loading"
                        class="login-btn w-full py-3 text-white text-sm font-semibold flex items-center justify-center gap-2">
                    <span x-show="!loading">
                        <i class="bi bi-box-arrow-in-right mr-1"></i> Sign In
                    </span>
                    <span x-show="loading" class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                            <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Signing in...
                    </span>
                </button>
            </form>
        </div>

        {{-- Features --}}
        <div class="mt-6 grid grid-cols-3 gap-3">
            <div class="feature-badge p-3 text-center">
                <i class="bi bi-key-fill text-cyan-400 text-lg block mb-1"></i>
                <span class="text-white/40 text-xs">Licence Mgmt</span>
            </div>
            <div class="feature-badge p-3 text-center">
                <i class="bi bi-ticket-fill text-indigo-400 text-lg block mb-1"></i>
                <span class="text-white/40 text-xs">Ticketing</span>
            </div>
            <div class="feature-badge p-3 text-center">
                <i class="bi bi-bar-chart-fill text-purple-400 text-lg block mb-1"></i>
                <span class="text-white/40 text-xs">Analytics</span>
            </div>
        </div>

        <p class="text-center text-white/20 text-xs mt-6">
            © {{ date('Y') }} Global Cyber Security Group. All rights reserved.
        </p>
    </div>
</div>
</body>
</html>
