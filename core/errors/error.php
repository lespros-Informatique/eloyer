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
            background-color: #f8d7da; /* Fond rouge pâle */
            color: #721c24;
            font-family: 'Lato', sans-serif;
        }
        .payment-error-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }
        .error-icon {
            font-size: 5rem;
            color: #721c24;
        }
        .error-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-top: 20px;
            color: #721c24;
        }
        .error-message {
            font-size: 1.2rem;
            margin-top: 10px;
            margin-bottom: 30px;
            color: #333;
        }
        .btn-try-again {
            background-color: #fbb13c;
            border-color: #e08a00;
            color: #fff;
            padding: 10px 20px;
            font-size: 1.2rem;
            border-radius: 50px;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-try-again:hover {
            background-color: #e08a00;
            border-color: #c97a00;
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
    <div class="payment-error-container">
        <div class="error-icon">
            <i class="fas fa-times-circle"></i>
        </div>
        <h1 class="error-title">Paiement Échoué</h1>
        <p class="error-message">Votre paiement n'a pas pu être traité. Veuillez vérifier vos informations de paiement ou réessayer.</p>
        <a class="btn btn-try-again" href="<?=RACINE_2?>heberge/list">Réessayer</a>
        <p class="mt-3">Si le problème persiste, veuillez contacter notre service client.</p>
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