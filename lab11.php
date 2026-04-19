<?php
echo "<h2>Часть 1</h2>";
//1.
$file = fopen("test.txt", "w");
fwrite($file, "Привет, мир!");
fclose($file);
// 2.
$content = file_get_contents("test.txt");
echo "<p>2. Содержимое файла test.txt: <strong>$content</strong></p>";
// 3.
rename("test.txt", "mir.txt");
echo "<p>3. Файл переименован в <strong>mir.txt</strong></p>";
// 4.
if (!file_exists("folder")) mkdir("folder");
rename("mir.txt", "folder/mir.txt");
echo "<p>4. Создана папка <strong>folder</strong>, файл mir.txt перемещён в неё</p>";
// 5.
copy("folder/mir.txt", "folder/world.txt");
echo "<p>5. Создана копия файла: <strong>folder/world.txt</strong></p>";
// 6.
$size_b = filesize("folder/world.txt");
$size_mb = round($size_b / 1024 / 1024, 4);
$size_gb = round($size_b / 1024 / 1024 / 1024, 6);
echo "<p>6. Размер файла world.txt:<br>
      • $size_b байт<br>
      • $size_mb МБ<br>
      • $size_gb ГБ</p>";

// 7.
unlink("folder/world.txt");
echo "<p>7. Файл world.txt удалён</p>";

// 8.
echo "<p>8. Проверка существования файлов:<br>";
echo "• world.txt — " . (file_exists("folder/world.txt") ? "существует" : "<strong>удалён</strong>") . "<br>";
echo "• mir.txt — " . (file_exists("folder/mir.txt") ? "<strong>существует</strong>" : "не найден") . "</p>";
echo "<h2>Часть 2.</h2>";
// 1.
if (!file_exists("test")) {
    mkdir("test");
    echo "<p>1. Папка <strong>test</strong> создана</p>";
}
// 2.
rename("test", "www");
echo "<p>2. Папка переименована в <strong>www</strong></p>";
// 3. 
rmdir("www");
echo "<p>3. Папка www удалена</p>";

// 4.
mkdir("test");
$folders = ["photos", "documents", "videos", "backup", "logs"];
echo "<p>4. Создаём папки:</p>";
foreach ($folders as $folder) {
    mkdir("test/" . $folder);
    echo "→ test/<strong>$folder</strong> создана<br>";
}
// 5. 
echo "<p>5. Файлы с расширением .jpg в текущей папке:</p>";
$jpg_files = glob("*.jpg");
if (count($jpg_files) > 0) {
    foreach ($jpg_files as $file) {
        echo "• " . basename($file) . " (" . filesize($file) . " байт)<br>";
    }
} else {
    echo "<p>Файлов .jpg не найдено в папке lab11.</p>";
}
?>
