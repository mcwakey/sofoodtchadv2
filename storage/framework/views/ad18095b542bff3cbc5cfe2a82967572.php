<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full bg-[#f6f3ec]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="robots" content="noindex,nofollow">
    <title>Login — SoFood Control Room</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/admin.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-full bg-[#f6f3ec] text-gray-950 antialiased">
    <main class="flex min-h-screen items-center justify-center p-4 sm:p-8">
        <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl border border-black/5 bg-white shadow-2xl shadow-green-950/10 lg:grid-cols-[.9fr_1.1fr]">
            <section class="relative hidden min-h-[650px] overflow-hidden bg-[#102a1b] p-10 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 20% 15%,#d4ac54 0,transparent 28%),radial-gradient(circle at 85% 85%,#4d8154 0,transparent 36%)"></div>
                <div class="relative">
                    <img src="<?php echo e(asset('assets/brand/sofood-logo-light.png')); ?>" alt="SoFood Tchad" class="h-12 w-auto object-contain object-left">
                    <p class="mt-3 text-xs font-bold uppercase tracking-[.24em] text-[#d4ac54]">Control Room</p>
                </div>
                <div class="relative max-w-sm">
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-[#d4ac54]">Content, safely managed</p>
                    <h1 class="mt-4 text-4xl font-bold leading-tight">The website stays on-brand. Your team stays in control.</h1>
                    <p class="mt-5 text-sm leading-7 text-green-50/75">Manage products, stories, partners, translations and enquiries without changing the approved SoFood Design System.</p>
                </div>
                <p class="relative text-xs text-green-50/55">Private access for authorized SoFood staff.</p>
            </section>

            <section class="flex min-h-[560px] items-center px-6 py-12 sm:px-12 lg:px-16">
                <div class="mx-auto w-full max-w-md">
                    <div class="lg:hidden">
                        <img src="<?php echo e(asset('assets/brand/sofood-logo-dark.png')); ?>" alt="SoFood Tchad" class="h-11 w-auto object-contain object-left">
                        <p class="mt-2 text-xs font-bold uppercase tracking-[.2em] text-green-800">Control Room</p>
                    </div>
                    <p class="mt-10 text-xs font-bold uppercase tracking-[.2em] text-green-700 lg:mt-0">Secure administration</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight">Welcome back</h2>
                    <p class="mt-2 text-sm text-gray-500">Sign in with your authorized SoFood account.</p>

                    <?php if($errors->any()): ?>
                        <div class="alert-error mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('admin.login.submit')); ?>" class="mt-8 space-y-5" data-no-unsaved>
                        <?php echo csrf_field(); ?>
                        <label class="block">
                            <span class="text-sm font-semibold text-gray-800">Email</span>
                            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username" class="mt-2 block h-12 w-full rounded-xl border-gray-300 bg-white px-4 shadow-sm focus:border-green-700 focus:ring-green-700">
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold text-gray-800">Password</span>
                            <input type="password" id="password" name="password" required autocomplete="current-password" class="mt-2 block h-12 w-full rounded-xl border-gray-300 bg-white px-4 shadow-sm focus:border-green-700 focus:ring-green-700">
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                            <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-green-700 focus:ring-green-700">
                            Keep me signed in on this device
                        </label>
                        <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl bg-green-800 px-5 text-sm font-bold text-white shadow-sm transition hover:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2">Login</button>
                    </form>

                    <a href="<?php echo e(route('home')); ?>" class="mt-7 inline-flex text-sm font-semibold text-green-800 hover:text-green-950">← Return to the public website</a>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofoodtchadv2\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>