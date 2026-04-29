<!DOCTYPE html>
<html>
<head>
    <title>BY Yellowisp53</title>
</head>
<body>
    <?php
    phpinfo();
    // использование echo
    echo 'Дароу старый';
    echo "<br>";
    // использование print
    print "Хаю хай с вами ИванГай";
    echo "<br>";
    // использование разных типов данных
    $name = "Роберт Полсон";
    $age = 18;
    $height = 1.78;
    $is_student = true;
    echo "Имя: $name <br>";
    echo "Возраст: $age <br>";
    echo "Рост: $height м <br>";
    echo "Студент: " . ($is_student ? 'Да' : 'Нет') . "<br>";
    // константы
    define("M1", "Тайлер?");
    echo M1;
    echo "<br>";
    const HOST = "localhost";
    echo HOST;
    echo "<br>";
    // Внутри функции тоже работает
    function printpokaz() 
    {
        echo M1;
    }
    printpokaz(); // Выведет: Тайлер?
    // предопределённая переменная
    echo "<br>";
    echo gettype($age) . "<br>";
    echo isset($age) . "<br>";
    echo "Ваш браузер: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
    // предопределённая константа
    ?>
</body>
</html>