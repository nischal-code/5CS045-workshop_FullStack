<?php
require __DIR__ . '/config.php';

$search = trim($_GET['q'] ?? '');
$level = $_GET['level'] ?? '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

// Level options come from the table
$levels = $pdo->query('SELECT DISTINCT lvl FROM Courses WHERE lvl IS NOT NULL ORDER BY lvl')
    ->fetchAll(PDO::FETCH_COLUMN);
if (!in_array($level, $levels, true)) {
    $level = '';
}

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'Name LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($level !== '') {
    $where[] = 'lvl = :level';
    $params['level'] = $level;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM Courses' . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
$page = min($page, $totalPages);

$stmt = $pdo->prepare('SELECT * FROM Courses' . $whereSql . ' ORDER BY id LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string) $value);
}
?>
<?php 
require "Header.php";
 ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Courses</title>
    <style>
        body { font-family: sans-serif; 
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-content: center;
    }
        form{
            margin: auto;
        }
        .grid { display: grid;max-width: 900px;grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .center{
            width: 100vw;
            display: flex;
            justify-content: center;
        }
        .card { border: 1px solid #ccc; border-radius: 8px; padding: 1rem; }
        .card img { width: 100%; }
        h1{
            text-align: center;
        }
    </style>
</head>
<body>
<h1>Courses</h1>

<form method="get">
    <input type="search" name="q" placeholder="Search courses" value="<?= e($search) ?>">
    <select name="level">
        <option value="">All levels</option>
        <?php foreach ($levels as $option): ?>
            <option value="<?= e($option) ?>" <?= $level === $option ? 'selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
    <a href="courses.php">Reset</a>
</form>

<?php
echo "<div class='center'>";
echo '<div class="grid">';

if (!$courses) {
    echo '<p>No records found.</p>';
}

foreach ($courses as $course) {
    $image = $course['MainImage']
        ? 'uploads/' . rawurlencode($course['MainImage'])
        : $course['src'];

    echo '<article class="card">';

    if ($image) {
        echo '<img src="' . e($image) . '" alt="' . e($course['alt']) . '">';
    }

    echo '<h3>' . e($course['Name']) . '</h3>';
    echo '<p>' . e($course['description']) . '</p>';
    echo '<p>' . e($course['modules']) . ' | ' . e($course['lvl']) . ' | ' . e($course['durationHr']) . ' hr</p>';
    echo '</article>';
}

echo '</div>';
echo '</div>';
?>

<?php
echo '<p>';

for ($i = 1; $i <= $totalPages; $i++) {
    $url = '?' . http_build_query([
        'q' => $search,
        'level' => $level,
        'page' => $i,
    ]);

    echo '<a href="' . e($url) . '">' . $i . '</a> ';
}

echo '</p>';
?>
</body>
</html>
<?php 
require "footer.php";
?>