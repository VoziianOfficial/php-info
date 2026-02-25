<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $title; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        body {
            background-image: linear-gradient(rgba(200, 200, 200, 0.7), rgba(200, 200, 200, 0.7)), url(../img/code.jpg);
            background-attachment: fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            padding-left: 10px;
            padding-right: 10px;
            box-sizing: border-box;
            font-weight: 600;

        }

        header {
            background: #ffffff;
            padding: 15px 10px;
            border-bottom: 2px solid #0e67c0;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding-left: 12px;
        }

        .main-wrapper {
            flex: 1;
            padding-left: 12px;
            padding-right: 12px;
        }


        a {
            color: black;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        a:hover {
            color: #0d6efd;
        }

        footer {
            background: #343a40;
            color: #ffffff;
            border-top: 5px solid #0d6efd;
            padding: 20px 10px;
            padding-left: 12px;
            margin-top: auto;
        }

        h1,
        .time-box {
            background: #ffffff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: inline-block;
        }

        #text {
            color: aliceblue;
        }
    </style>
</head>

<body>
    <header>
        <!-- Ссылки для перехода на другую страницу -->
        <a href="../index.php">Home</a> |
        <a href="../about.php">About</a> |
        <a href="../arrays.php">Arrays</a> |
        <a href="../comments.php">Comments</a> |
        <a href="../functions.php">Functions</a> |
        <a href="../loops.php">Loops</a> |
        <a href="../operators.php">Operators</a> |
        <a href="../variables.php">Variables</a> |
        <a href="../form/form.php">Form</a> |
        <a href="../files.php">Files</a> |
        <a href="../send_email.php">Email</a> |
        <a href="../hooks.php">Hooks</a> |
        <a href="../contacts.php">Contacts</a> |
    </header>