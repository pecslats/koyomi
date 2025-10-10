<?php
date_default_timezone_set('Asia/Tokyo');

$selectedMonth = isset($_GET['selectedMonth']) ? $_GET['selectedMonth'] : date('Y-n');

$baseDay = "{$selectedMonth}-1";
$baseTimestamp = strtotime($baseDay);

if ($baseTimestamp === false) {
    $selectedMonth = date('Y-n');
    $baseDay = "{$selectedMonth}-1";
    $baseTimestamp = strtotime($baseDay);
}

$prev = date('Y-n', strtotime("{$baseDay} -1 month"));
$next = date('Y-n', strtotime("{$baseDay} +1 month"));

$numberOfDaysInMonth = (int)date('t', $baseTimestamp);
$dayOfWeekOfFirstDay = (int)date('w', $baseTimestamp);

$week = $weeks = [];
$today = date('Y-n-j');

for ($i = 1, $j = $dayOfWeekOfFirstDay; $i <= $numberOfDaysInMonth; $i++, $j++) {
    if ($j === 7) $j = 0;

    array_push($week, (string)$i);

    if ($i === $numberOfDaysInMonth) {
        array_push($weeks, $week);
        break;
    }

    if ($j === 6) {
        array_push($weeks, $week);
        $week = [];
    }
}

function insertTd($numberOfDays) {
    for ($i = 0; $i < 7 - $numberOfDays; $i++) {
        echo '<td></td>';
    }
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title></title>
    </head>
    <body>
        <div>
            <h3>
                <a href="?selectedMonth=<?= $prev ?>">&lt;</a><?= $selectedMonth ?><a href="?selectedMonth=<?= $next ?>">&gt;</a>
            </h3>
            <table border="1">
                <tr>
                    <th>Sun</th>
                    <th>Mon</th>
                    <th>Tue</th>
                    <th>Wed</th>
                    <th>Thu</th>
                    <th>Fri</th>
                    <th>Sat</th>
                </tr>
                <?php foreach ($weeks as $week): ?>
                    <tr>
                        <?php if ($week === reset($weeks)) insertTd(count($week)); ?>
                        <?php foreach ($week as $day): ?>
                            <?php if ("{$selectedMonth}-{$day}" === $today): ?>
                                <td class="today"><?= $day ?></td>
                            <?php else: ?>
                                <td><?= $day ?></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if ($week === end($weeks)) insertTd(count($week)); ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </body>
</html>
