<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="./static/css/bootstrap.min.css">
    <script scr="./static/css/bootstrap.min.js"></script>
</head>
<body>
    <div class="navbar navbar-inverse navbar-fixed-top">
        <ul class="nav navbar-nav">
            <li>
                <a href="./index.php">Accueil</a>
            </li>
            <?php
                if(session_status()==PHP_SESSION_NONE)
                    session_start();
                if(isset($_SESSION['loginSuccess'])){
                    if($_SESSION['loginSuccess']['role']=="prof"){?>
                    <li>
                        <a href="./addEtdForm.php">Ajouter</a>
                    </li>
            <?php
                    }
                }
            ?>

                <li>
                    <a href="./logout.php">Déconnecter [ <?php echo @$_SESSION['loginSuccess']['role']; ?> ]</a>
                </li>
        </ul>
    </div>
</body>
</html>