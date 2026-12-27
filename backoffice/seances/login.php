<?php
require __DIR__ . '/../../config/database.php';



?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AstroNight | Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080D18] flex items-center justify-center px-4">

    <div class="bg-[#111C2D] w-full max-w-md p-8 rounded-2xl border border-white/10 shadow-xl">

        <!-- Logo -->
        <div class="text-center mb-8">
            <h1 class="text-3xl text-[#D6B875] font-bold">
                ✦ AstroNight
            </h1>

            <p class="text-gray-400 mt-3">
                Bienvenue ! Connectez-vous à votre compte.
            </p>
        </div>

        <!-- Login Form -->
        <form action="login.php" method="POST">

            <!-- Email -->
            <div class="mb-5">
                <label class="block text-white mb-2">
                    Adresse Email
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="exemple@email.com"
                    required
                    class="w-full bg-[#080D18] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-[#D6B875]"
                >
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label class="block text-white mb-2">
                    Mot de passe
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Votre mot de passe"
                    required
                    class="w-full bg-[#080D18] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-[#D6B875]"
                >
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-[#D6B875] text-[#080D18] font-semibold py-3 rounded-full hover:bg-white transition">
                Se connecter
            </button>

        </form>

        <p class="text-gray-400 text-center mt-7 text-sm">
            Vous n'avez pas de compte ?
            <a href="sign_up.php" class="text-[#D6B875] hover:underline">
                S'inscrire
            </a>
        </p>

    </div>

</body>
</html>
