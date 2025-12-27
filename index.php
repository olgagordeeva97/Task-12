<?php
$example_persons_array = [
    ['fullname' => 'Иванов Иван Иванович', 'job' => 'tester'],
    ['fullname' => 'Степанова Наталья Степановна', 'job' => 'frontend-developer'],
    ['fullname' => 'Пащенко Владимир Александрович', 'job' => 'analyst'],
    ['fullname' => 'Громов Александр Иванович', 'job' => 'fullstack-developer'],
    ['fullname' => 'Славин Семён Сергеевич', 'job' => 'analyst'],
    ['fullname' => 'Цой Владимир Антонович', 'job' => 'frontend-developer'],
    ['fullname' => 'Быстрая Юлия Сергеевна', 'job' => 'PR-manager'],
    ['fullname' => 'Шматко Антонина Сергеевна', 'job' => 'HR-manager'],
    ['fullname' => 'аль-Хорезми Мухаммад ибн-Муса', 'job' => 'analyst'],
    ['fullname' => 'Бардо Жаклин Фёдоровна', 'job' => 'android-developer'],
    ['fullname' => 'Шварцнегер Арнольд Густавович', 'job' => 'babysitter'],
];

function getPartsFromFullname($fullname) {
    $parts = explode(' ', $fullname);
    return ['surname' => $parts[0], 'name' => $parts[1], 'patronomyc' => $parts[2]];
}

function getFullnameFromParts($surname, $name, $patronomyc) {
    return $surname . ' ' . $name . ' ' . $patronomyc;
}

function getShortName($fullname) {
    $parts = getPartsFromFullname($fullname);
    return $parts['name'] . ' ' . mb_substr($parts['surname'], 0, 1) . '.';
}

function getGenderFromName($fullname) {
    $parts = getPartsFromFullname($fullname);
    $score = 0;
    if (mb_substr($parts['surname'], -2) === 'ва') $score--;
    if (mb_substr($parts['name'], -1) === 'а') $score--;
    if (mb_substr($parts['patronomyc'], -3) === 'вна') $score--;
    if (mb_substr($parts['surname'], -1) === 'в') $score++;
    if (in_array(mb_substr($parts['name'], -1), ['й', 'н'])) $score++;
    if (mb_substr($parts['patronomyc'], -2) === 'ич') $score++;
    return $score <=> 0;
}

function getGenderDescription($persons) {
    $total = count($persons);
    $male = 0;
    $female = 0;
    foreach ($persons as $p) {
        $g = getGenderFromName($p['fullname']);
        if ($g === 1) $male++;
        if ($g === -1) $female++;
    }
    $unk = $total - $male - $female;
    return [
        'male' => round($male / $total * 100, 1),
        'female' => round($female / $total * 100, 1),
        'unknown' => round($unk / $total * 100, 1)
    ];
}

function getPerfectPartner($surname, $name, $patronomyc, $persons) {
    $surname = mb_convert_case($surname, MB_CASE_TITLE, 'UTF-8');
    $name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
    $patronomyc = mb_convert_case($patronomyc, MB_CASE_TITLE, 'UTF-8');
    $fullname = getFullnameFromParts($surname, $name, $patronomyc);
    $gender = getGenderFromName($fullname);
    do {
        $random = $persons[array_rand($persons)];
        $randomGender = getGenderFromName($random['fullname']);
    } while ($gender === $randomGender || $randomGender === 0);
    $userShort = getShortName($fullname);
    $randShort = getShortName($random['fullname']);
    $percent = number_format(rand(5000, 10000) / 100, 2);
    return "$userShort + $randShort =<br><strong>♡ Идеально на $percent% ♡</strong>";
}

$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['task']) && $_POST['task'] === 'partner') {
        $result = getPerfectPartner($_POST['surname'], $_POST['name'], $_POST['patronomyc'], $example_persons_array);
    }
    if (isset($_POST['task']) && $_POST['task'] === 'gender') {
        $g = getGenderDescription($example_persons_array);
        $result = "Мужчины: {$g['male']}%<br>Женщины: {$g['female']}%<br>Не удалось определить: {$g['unknown']}%";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP Генератор пары</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f3f3f3; }
        .card { background: white; padding: 20px; max-width: 400px; margin: auto; border-radius: 10px; }
        input { width: 100%; padding: 10px; margin: 5px 0; }
        button { padding: 10px; width: 100%; margin-top: 10px; cursor: pointer; }
        .result { margin-top: 20px; font-size: 18px; text-align: center; }
    </style>
</head>
<body>

<div class="card">
    <h2>Идеальная пара</h2>

    <form method="POST">
        <input type="hidden" name="task" value="partner">
        <input type="text" name="surname" placeholder="Фамилия" required>
        <input type="text" name="name" placeholder="Имя" required>
        <input type="text" name="patronomyc" placeholder="Отчество" required>
        <button>Найти идеальную пару</button>
    </form>

    <form method="POST">
        <input type="hidden" name="task" value="gender">
        <button style="background:#ddd;margin-top:10px;">Гендерный состав массива</button>
    </form>

    <div class="result"><?= $result ?></div>
</div>

</body>
</html>

