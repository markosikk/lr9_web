<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная № 9, вариант 8 — Петросян Марк Эдуардович, 251-361</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="container header-content">
        <img class="university-logo" src="logo.svg" alt="Московский Политех" width="254" height="70">
        <div class="header-text">
            <h1>Лабораторная работа № 9</h1>
            <p>Петросян Марк Эдуардович · группа 251-361 · вариант 8</p>
        </div>
    </div>
</header>

<main class="container main-content">
    <?php
    // Исходные параметры вычислений.
    $start_value = -10;
    $encounting = 50;
    $step = 1;
    $min_value = -100;
    $max_value = 1000;
    $type = 'D';
    $cycle = 'for';

    if (isset($_GET['start']) && is_numeric($_GET['start'])) {
        $start_value = max(-10000, min(10000, (float) $_GET['start']));
    }
    if (isset($_GET['count']) && is_numeric($_GET['count'])) {
        $encounting = max(1, min(10000, (int) $_GET['count']));
    }
    if (isset($_GET['step']) && is_numeric($_GET['step'])) {
        $step = max(-10000, min(10000, (float) $_GET['step']));
    }
    if (isset($_GET['min']) && is_numeric($_GET['min'])) {
        $min_value = max(-100000000, min(100000000, (float) $_GET['min']));
    }
    if (isset($_GET['max']) && is_numeric($_GET['max'])) {
        $max_value = max(-100000000, min(100000000, (float) $_GET['max']));
    }
    if (isset($_GET['type']) && in_array($_GET['type'], ['A', 'B', 'C', 'D', 'E'], true)) {
        $type = $_GET['type'];
    }
    if (isset($_GET['cycle']) && in_array($_GET['cycle'], ['for', 'while', 'do'], true)) {
        $cycle = $_GET['cycle'];
    }

    $type_names = [
        'A' => 'Простой текст',
        'B' => 'Маркированный список',
        'C' => 'Нумерованный список',
        'D' => 'Таблица',
        'E' => 'Блоки'
    ];

    function calculateFunction($x) {
        if ($x <= 10) {
            $f = 7 * $x + 18;
        } elseif ($x < 20) {
            $denominator = 8 - $x * 0.5;
            if (abs($denominator) < 0.000000001) {
                return 'error';
            }
            $f = ($x - 17) / $denominator;
        } else {
            $f = ($x + 4) * ($x - 7);
        }
        return round($f, 3);
    }

    function calculateRow(&$rows, $x, $min_value, $max_value) {
        $f = calculateFunction($x);
        $rows[] = ['x' => $x, 'f' => $f];
        return $f !== 'error' && ($f < $min_value || $f >= $max_value);
    }

    function formatNumber($number) {
        return number_format($number, 3, '.', '');
    }

    function formatArgument($number) {
        $value = rtrim(rtrim(number_format($number, 3, '.', ''), '0'), '.');
        return $value === '-0' || $value === '' ? '0' : $value;
    }

    function formatRow($row) {
        $x = formatArgument($row['x']);
        $f = $row['f'] === 'error' ? 'error' : formatNumber($row['f']);
        return 'f(' . $x . ')=' . $f;
    }

    $rows = [];
    $x = $start_value;

    switch ($cycle) {
        case 'for':
            for ($i = 0; $i < $encounting; $i++, $x = round($x + $step, 9)) {
                if (calculateRow($rows, $x, $min_value, $max_value)) {
                    break;
                }
            }
            break;

        case 'while':
            $i = 0;
            while ($i < $encounting) {
                $stop = calculateRow($rows, $x, $min_value, $max_value);
                $i++;
                $x = round($x + $step, 9);
                if ($stop) {
                    break;
                }
            }
            break;

        case 'do':
            $i = 0;
            do {
                $stop = calculateRow($rows, $x, $min_value, $max_value);
                $i++;
                $x = round($x + $step, 9);
                if ($stop) {
                    break;
                }
            } while ($i < $encounting);
            break;
    }

    $values = [];
    foreach ($rows as $row) {
        if ($row['f'] !== 'error') {
            $values[] = $row['f'];
        }
    }
    $sum = array_sum($values);
    $average = count($values) > 0 ? $sum / count($values) : null;
    $minimum = count($values) > 0 ? min($values) : null;
    $maximum = count($values) > 0 ? max($values) : null;
    ?>

    <section class="intro" aria-labelledby="intro-title">
        <div class="section-overline">Табулирование функций</div>
        <h2 id="intro-title">Вычисление кусочной функции</h2>
        <div class="formula" aria-label="Кусочная функция варианта 8">
            <div class="formula-head">f(x) =</div>
            <div class="formula-brace">{</div>
            <div class="formula-lines">
                <div><strong>7x + 18</strong><span>при x ≤ 10</span></div>
                <div><strong>(x − 17) / (8 − 0.5x)</strong><span>при 10 &lt; x &lt; 20</span></div>
                <div><strong>(x + 4)(x − 7)</strong><span>при x ≥ 20</span></div>
            </div>
        </div>
    </section>

    <section class="panel" aria-labelledby="settings-title">
        <div class="panel-heading">
            <h2 id="settings-title">Параметры вычислений</h2>
        </div>
        <form action="index.php" method="get" class="settings-form">
            <div class="field">
                <label for="start">Начальное x</label>
                <input id="start" name="start" type="number" step="1" min="-10000" max="10000" value="<?php echo formatArgument($start_value); ?>" required>
            </div>
            <div class="field">
                <label for="count">Количество</label>
                <input id="count" name="count" type="number" step="1" min="1" max="10000" value="<?php echo $encounting; ?>" required>
            </div>
            <div class="field">
                <label for="step">Шаг</label>
                <input id="step" name="step" type="number" step="1" min="-10000" max="10000" value="<?php echo formatArgument($step); ?>" required>
            </div>
            <div class="field">
                <label for="min">Минимум f(x)</label>
                <input id="min" name="min" type="number" step="any" value="<?php echo formatArgument($min_value); ?>" required>
            </div>
            <div class="field">
                <label for="max">Максимум f(x)</label>
                <input id="max" name="max" type="number" step="any" value="<?php echo formatArgument($max_value); ?>" required>
            </div>
            <div class="field">
                <label for="type">Тип вёрстки</label>
                <select id="type" name="type">
                    <?php foreach ($type_names as $key => $name): ?>
                        <option value="<?php echo $key; ?>"<?php echo $type === $key ? ' selected' : ''; ?>><?php echo $key . ' — ' . $name; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="cycle">Цикл</label>
                <select id="cycle" name="cycle">
                    <option value="for"<?php echo $cycle === 'for' ? ' selected' : ''; ?>>for — со счётчиком</option>
                    <option value="while"<?php echo $cycle === 'while' ? ' selected' : ''; ?>>while — с предусловием</option>
                    <option value="do"<?php echo $cycle === 'do' ? ' selected' : ''; ?>>do...while — с постусловием</option>
                </select>
            </div>
            <div class="field field-button">
                <button type="submit">Вычислить</button>
            </div>
        </form>
    </section>

    <section class="panel results-panel" aria-labelledby="results-title">
        <div class="panel-heading">
            <h2 id="results-title">Результаты вычислений</h2>
        </div>
        <?php
        switch ($type) {
            case 'A':
                echo '<span class="plain-output">';
                foreach ($rows as $index => $row) {
                    if ($index > 0) {
                        echo '<br>';
                    }
                    echo htmlspecialchars(formatRow($row), ENT_QUOTES, 'UTF-8');
                }
                echo '</span>';
                break;

            case 'B':
                echo '<ul class="result-list">';
                foreach ($rows as $row) {
                    echo '<li>' . htmlspecialchars(formatRow($row), ENT_QUOTES, 'UTF-8') . '</li>';
                }
                echo '</ul>';
                break;

            case 'C':
                echo '<ol class="result-list">';
                foreach ($rows as $row) {
                    echo '<li>' . htmlspecialchars(formatRow($row), ENT_QUOTES, 'UTF-8') . '</li>';
                }
                echo '</ol>';
                break;

            case 'D':
                echo '<div class="table-scroll"><table class="result-table">';
                echo '<thead><tr><th scope="col">№</th><th scope="col">x</th><th scope="col">f(x)</th></tr></thead><tbody>';
                foreach ($rows as $index => $row) {
                    $value = $row['f'] === 'error' ? 'error' : formatNumber($row['f']);
                    echo '<tr><td>' . ($index + 1) . '</td><td>' . formatArgument($row['x']) . '</td><td>' . $value . '</td></tr>';
                }
                echo '</tbody></table></div>';
                break;

            case 'E':
                echo '<div class="block-output">';
                foreach ($rows as $row) {
                    echo '<div class="function-block">' . htmlspecialchars(formatRow($row), ENT_QUOTES, 'UTF-8') . '</div>';
                }
                echo '</div>';
                break;
        }
        ?>
    </section>

    <section class="panel stats-panel" aria-labelledby="stats-title">
        <div class="panel-heading"><h2 id="stats-title">Итоги вычислений</h2></div>
        <div class="stats-grid">
            <div class="stat"><span>Минимальное значение</span><strong><?php echo $minimum === null ? '—' : formatNumber($minimum); ?></strong></div>
            <div class="stat"><span>Максимальное значение</span><strong><?php echo $maximum === null ? '—' : formatNumber($maximum); ?></strong></div>
            <div class="stat"><span>Среднее арифметическое</span><strong><?php echo $average === null ? '—' : formatNumber($average); ?></strong></div>
            <div class="stat"><span>Сумма значений</span><strong><?php echo count($values) === 0 ? '—' : formatNumber($sum); ?></strong></div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-content">
        <span>Тип вёрстки: <?php echo $type . ' — ' . htmlspecialchars($type_names[$type], ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
</footer>
</body>
</html>
