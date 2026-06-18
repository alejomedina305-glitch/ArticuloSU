<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="padre">
        <div class="hijo">1</div>
        <div class="hijo">2</div>
        <div class="hijo">3</div>
        <div class="hijo">4</div>
        <div class="hijo">5</div>
    </div>
    <style>
        .padre {
            display: flex;
            flex-direction: row;
            justify-content: space-around;
            align-items: stretch;
            gap: 15px;
            width: 300px;
            height: 200px;
            padding: 50px;
            background-color: antiquewhite;
        }

        .hijo {
            color: red;
            padding: 10px;
            font-size: 30px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            background-color: pink;
            border: 5px, dotted, white;
        }
    </style>
</body>
</html>