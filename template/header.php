
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #263b59;
            color: white;
            padding: 20px;
        }

        .layout {
            display: flex;
            min-height: 80vh;
        }

        nav {
            width: 220px;
            padding: 20px;
            background: #e8edf4;
        }

        nav a {
            display: block;
            padding: 12px;
            color: #263b59;
            text-decoration: none;
        }

        nav a:hover {
            background: #d5dfec;
        }

        main {
            flex: 1;
            padding: 25px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e8edf4;
        }

        input, textarea, select {
            padding: 9px;
            margin: 5px 0 12px;
            max-width: 100%;
        }

        button {
            padding: 10px 18px;
            cursor: pointer;
        }

        footer {
            background: #263b59;
            color: white;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <h1>Aplikasi Modular PHP</h1>
</header>

<div class="layout">

<?php include __DIR__ . "/sidebar.php"; ?>

<main>
