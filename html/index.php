<?php
date_default_timezone_set('Asia/Tokyo');

$yearMonth = '';

if (isset($_GET['year-month'])) {
    $pattern = '/^\d{1,4}\-\d{1,2}$/';
    if (!preg_match($pattern, $_GET['year-month'])) {
        header('Location:/');
    }
    $yearMonth = $_GET['year-month'];
} else {
    $yearMonth = date('Y-n');
}

$normalizedYearMonth = $yearMonth;
$exploded = explode('-', $yearMonth);

if (strlen($exploded[0]) === 1) {
    $normalizedYearMonth = "000{$yearMonth}";
} elseif (strlen($exploded[0]) === 2) {
    $normalizedYearMonth = "00{$yearMonth}";
} elseif (strlen($exploded[0]) === 3) {
    $normalizedYearMonth = "0{$yearMonth}";
}

try {
    $date = new DateTime($normalizedYearMonth);
} catch (DateMalformedStringException $e) {
    header('Location:/');
}

$numberOfDaysInMonth = (int)$date->format('t');
$dayOfWeekOfFirstDay = (int)$date->format('w');

$prev = ltrim($date->modify('-1 month')->format('Y-n'), '0');
$next = ltrim($date->modify('+2 month')->format('Y-n'), '0');

$weeks = [];
$today = date('Y-n-j');

for ($i = 1, $j = $dayOfWeekOfFirstDay, $week = []; $i <= $numberOfDaysInMonth; $i++, $j++) {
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

function insertEmptyTds(int $numberOfDays) {
    for ($i = 0; $i < $numberOfDays; $i++) {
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
                <a href="?year-month=<?= $prev ?>">&lt;</a><?= $yearMonth ?><a href="?year-month=<?= $next ?>">&gt;</a>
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
                        <?php if ($week === reset($weeks)) insertEmptyTds(7 - count($week)); ?>
                        <?php foreach ($week as $day): ?>
                            <?php if ("{$yearMonth}-{$day}" === $today): ?>
                                <td class="today"><?= $day ?></td>
                            <?php else: ?>
                                <td><?= $day ?></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if ($week === end($weeks)) insertEmptyTds(7 - count($week)); ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </body>
</html>
