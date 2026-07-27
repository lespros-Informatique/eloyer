<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>E-loyer</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?=RACINE; ?>bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=RACINE; ?>dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?=RACINE; ?>dist/css/skins/_all-skins.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

    <style>
        body {
            background-color: #f1f8e9; /* Couleur de fond légère */
            font-family: 'Lato', sans-serif;
        }
        .payment-success-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }
        .success-icon {
            font-size: 5rem;
            color: #218380; /* Couleur de l'entreprise */
        }
        .success-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-top: 20px;
            color: #218380;
        }
        .success-message {
            font-size: 1.2rem;
            margin-top: 10px;
            margin-bottom: 30px;
            color: #333;
        }
        .btn-home {
            background-color: #fbb13c; /* Couleur de l'entreprise */
            color: #fff;
            padding: 10px 20px;
            font-size: 1.2rem;
            border-radius: 50px;
            transition: background-color 0.3s ease;
        }
        .btn-home:hover {
            background-color: #e08a00;
        }
        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.9rem;
            color: #aaa;
        }
        footer a {
            color: #fbb13c;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="payment-success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="success-title">Paiement Réussi !</h1>
        <p class="success-message">Votre paiement a été effectué avec succès. Merci pour votre confiance.</p>
        <a class="btn btn-home" href="<?=RACINE; ?>">Retour à la page d'accueil</a>
    </div>

<footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> beta
    </div>
    <strong>Copyright &copy; 2025 <a href="">E-loyer</a>.</strong> All rights
    reserved.
  </footer>

</body>

</html>
