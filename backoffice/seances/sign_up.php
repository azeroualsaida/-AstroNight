<?php

require __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sign_up_submit'])) {


    $username = trim(htmlspecialchars($_POST['nom']));
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));



    if (!$username || !$email || !$password) {
        echo "please fill in all inputs!";
    } else {
        header("location: login.php");
    }

    // insert qurey 

    $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe)  VALUES (:nom, :email, :mot_de_passe)");
     echo '</pre>';
 print_r($stmt);
  echo '</pre>';
    $result = $stmt->execute(
        [
            'nom' => $username,
            'email' => $email,
            'mot_de_passe' => $password
        ]

    );
  echo '</pre>';
 print_r($result);
  echo '</pre>';

    if(!$result){
       echo "query failed !!!!";
       exit();
    }

    header("Location: index.php");
    exit();
    // print_r ($stmt);


    //  echo '</pre>';
//  print_r($user);
//   echo '</pre>';
    //garder user id dans session 

    // header("Location: index.php");

}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AstroNight | Sign Up</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080D18] flex items-center justify-center px-4 py-10">

    <div class="bg-[#111C2D] w-full max-w-md p-8 rounded-2xl border border-white/10 shadow-xl">

        <!-- Logo -->
        <div class="text-center mb-8">

            <h1 class="text-3xl text-[#D6B875] font-bold">
                ✦ AstroNight
            </h1>

            <p class="text-gray-400 mt-3">
                Créez votre compte et explorez l'univers.
            </p>

        </div>
        <!-- Sign Up Form -->
        <form action="sign_up.php" method="POST">
            <!-- Full Name -->
            <div class="mb-5">

                <label class="block text-white mb-2">
                    Nom complet
                </label>

                <input type="text" name="nom" placeholder="Votre nom complet" required
                    class="w-full bg-[#080D18] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-[#D6B875]">

            </div>

            <!-- Email -->
            <div class="mb-5">

                <label class="block text-white mb-2">
                    Adresse Email
                </label>

                <input type="email" name="email" placeholder="exemple@email.com" required
                    class="w-full bg-[#080D18] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-[#D6B875]">

            </div>

            <!-- Password -->
            <div class="mb-5">

                <label class="block text-white mb-2">
                    Mot de passe
                </label>

                <input type="password" name="password" placeholder="Créer un mot de passe" required
                    class="w-full bg-[#080D18] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-[#D6B875]">

            </div>

            <button type="submit"
                class="w-full bg-[#D6B875] text-[#080D18] font-semibold py-3 rounded-full hover:bg-white transition"
                name="sign_up_submit">

                Créer un compte

            </button>

        </form>

        <!-- Login Link -->
        <p class="text-gray-400 text-center mt-7 text-sm">

            Vous avez déjà un compte ?

            <a href="login.php" class="text-[#D6B875] hover:underline">
                Se connecter
            </a>

        </p>

        <!-- Back Home -->
        <div class="text-center mt-5">

            <a href="index.php" class="text-gray-500 text-sm hover:text-[#D6B875] transition">
                ← Retour à l'accueil
            </a>

        </div>

    </div>

</body>

</html>