<?php
date_default_timezone_set('Europe/Moscow');
//выбираем тип верстки
function getCurrentParams($exclude = null) {
    $params = [];
    
    // если есть html_type сохраняем
    if (isset($_GET['html_type']) && ($_GET['html_type'] == 'TABLE' || $_GET['html_type'] == 'DIV')) {
        $params['html_type'] = $_GET['html_type'];
    }
    
    // если есть content сохраняем
    if (isset($_GET['content']) && $_GET['content'] >= 2 && $_GET['content'] <= 9) {
        $params['content'] = intval($_GET['content']);
    }
    
    // убираем искл параметр
    if ($exclude && isset($params[$exclude])) {
        unset($params[$exclude]);
    }
    
    return $params;
}

// ссылки из чисел
function outNumAsLink($x) {
    if ($x >= 2 && $x <= 9) {
        // сбрасываем тип верстки (html_type)
        $link = '?content=' . $x;
        return '<a href="' . $link . '" class="number-link">' . $x . '</a>';
    }
    return $x;
}

// для табличной верстки
function outTableForm() {
    if(!isset($_GET['content'])) {
        // 9x9 таблица
        echo '<table class="table-layout"><tr><th>×</th>';
        for($i = 2; $i <= 9; $i++) echo '<th>' . $i . '</th>';
        echo '</tr>';
        
        for($i = 2; $i <= 9; $i++) {
            echo '<tr><th>' . $i . '</th>';
            for($j = 2; $j <= 9; $j++) {
                echo '<td>' . ($i * $j) . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    } else {
        // один столбик
        $n = $_GET['content'];
        echo '<div class="single-column large">';
        echo '<h2>Таблица умножения на ' . $n . '</h2>';
        echo '<table class="two-column-table">';
        echo '<tr><th>Умножение</th><th>Результат</th></tr>';
        for($i = 2; $i <= 9; $i++) {
            echo '<tr>';
            // первая колонка
            echo '<td>' . outNumAsLink($n) . ' × ' . outNumAsLink($i) . '</td>';
            // вторая
            echo '<td>' . outNumAsLink($n * $i) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';
    }
}

// для блочной верстки
function outDivForm() {
    if(!isset($_GET['content'])) {
        // 8 колонок
        echo '<div class="div-layout">';
        for($i = 2; $i <= 9; $i++) {
            echo '<div class="div-column"><h3>' . outNumAsLink($i) . '</h3>';
            for($j = 2; $j <= 9; $j++) {
                echo outNumAsLink($i) . ' × ' . outNumAsLink($j) . ' = ' . outNumAsLink($i * $j);
                if($j < 9) echo '<br>';
            }
            echo '</div>';
        }
        echo '</div>';
    } else {
        // один столбик
        $n = $_GET['content'];
        echo '<div class="single-block-large">';
        echo '<h2>Таблица умножения на ' . $n . '</h2>';
        echo '<div class="block-content">';
        for($i = 2; $i <= 9; $i++) {
            echo '<div>';
            echo outNumAsLink($n) . ' × ' . outNumAsLink($i) . ' = ' . outNumAsLink($n * $i);
            echo '</div>';
        }
        echo '</div>';
        echo '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="header">
        <h1>Таблица умножения</h1>
        <div id="main_menu">
            <?php
            $params = getCurrentParams('html_type');
            
            // ссылка табличная верстка
            $tableLink = '?' . http_build_query(array_merge($params, ['html_type' => 'TABLE']));
            echo '<a href="' . $tableLink . '"';
            if (isset($_GET['html_type']) && $_GET['html_type'] == 'TABLE') {
                echo ' class="selected"';
            }
            echo '>Табличная верстка</a>';
            
            // ссылка блочная верстка
            $divLink = '?' . http_build_query(array_merge($params, ['html_type' => 'DIV']));
            echo '<a href="' . $divLink . '"';
            if (isset($_GET['html_type']) && $_GET['html_type'] == 'DIV') {
                echo ' class="selected"';
            }
            echo '>Блочная верстка</a>';
            ?>
        </div>
    </div>

    <!-- основное меню сбоку-->
    <div id="container">
        <div id="product_menu">
            <?php
            $params = getCurrentParams('content');
            
            // ссылка всё
            $allLink = !empty($params) ? '?' . http_build_query($params) : '?';
            echo '<a href="' . $allLink . '"';
            // при первой загрузке выделен
            if(!isset($_GET['content'])) {
                echo ' class="selected"';
            }
            echo '>Всё</a>';
            
            // для цифр 2-9
            for($i = 2; $i <= 9; $i++) {
                $numLink = '?' . http_build_query(array_merge($params, ['content' => $i]));
                echo '<a href="' . $numLink . '"';
                if(isset($_GET['content']) && $_GET['content'] == $i) {
                    echo ' class="selected"';
                }
                echo '>' . $i . '</a>';
            }
            ?>
        </div>

        <!-- таблица -->
        <div id="content">
            <?php
            // выбран content не выбран тип верстки оба
            if(isset($_GET['content']) && !isset($_GET['html_type'])) {
                echo '<div class="both-layouts">';
                echo '<h2>Таблица умножения на ' . $_GET['content'] . ' (оба варианта)</h2>';
                
                echo '<div class="layout-section">';
                echo '<h3>Табличная верстка:</h3>';
                // табличная верстка
                $n = $_GET['content'];
                echo '<table class="two-column-table both">';
                echo '<tr><th>Умножение</th><th>Результат</th></tr>';
                for($i = 2; $i <= 9; $i++) {
                    echo '<tr>';
                    echo '<td>' . outNumAsLink($n) . ' × ' . outNumAsLink($i) . '</td>';
                    echo '<td>' . outNumAsLink($n * $i) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
                echo '</div>';
                
                echo '<div class="layout-section">';
                echo '<h3>Блочная верстка:</h3>';
                // блочная верстка
                echo '<div class="block-example">';
                for($i = 2; $i <= 9; $i++) {
                    echo outNumAsLink($n) . ' × ' . outNumAsLink($i) . ' = ' . outNumAsLink($n * $i);
                    if($i < 9) echo '<br>';
                }
                echo '</div>';
                echo '</div>';
                
                echo '</div>';
            } else {
                // обычный выбор
                if(!isset($_GET['html_type']) || $_GET['html_type'] == 'TABLE') {
                    outTableForm();
                } else {
                    outDivForm();
                }
            }
            ?>
        </div>
    </div>

    <!-- о таблице -->
    <div id="footer">
        <?php
        if(!isset($_GET['html_type'])) {
            $s = 'Тип верстки: не выбран. ';
        } else if($_GET['html_type'] == 'TABLE') {
            $s = 'Тип верстки: табличная. ';
        } else {
            $s = 'Тип верстки: блочная. ';
        }
        
        if(!isset($_GET['content'])) {
            $s .= 'Содержание: вся таблица умножения. ';
        } else {
            $s .= 'Содержание: таблица умножения на ' . $_GET['content'] . '. ';
        }
        
        echo $s . 'Время: ' . date('H:i:s d.m.Y');
        ?>
    </div>
</body>
</html>