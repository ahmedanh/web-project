<?php
/**
 * UNIVERSITY WEB SYSTEMS COURSE APP (FINAL VERSION)
 * -------------------------------------------------
 * 1. Detailed Course Content (Based on uploaded PPTs).
 * 2. University Database (Colleges + Random Arabic Students).
 * 3. Full SQL Playground.
 */

// --- 1. CONFIGURATION ---
$host = 'localhost';
$db_user = 'root';
$db_pass = ''; 
$db_name = 'university_course_final';

// --- 2. ARABIC NAME GENERATOR (For Student Seeding) ---
$first_names_male = ['محمد', 'أحمد', 'علي', 'عمر', 'عثمان', 'إبراهيم', 'يوسف', 'خالد', 'حسن', 'عبدالله', 'طارق', 'سليمان', 'مصطفى', 'محمود'];
$first_names_female = ['فاطمة', 'زينب', 'مريم', 'سارة', 'نورة', 'آمنة', 'خديجة', 'عائشة', 'سلمى', 'هند', 'ليلى', 'شهد', 'رغد'];
$last_names = ['الفادني', 'الطيب', 'عبدالرحمن', 'الشيخ', 'بشير', 'محجوب', 'عوض', 'سعيد', 'مختار', 'عباس', 'النيل', 'حامد', 'ادريس', 'صالح'];

function generateArabName($m, $f, $l) {
    $is_female = rand(0, 1);
    $first = $is_female ? $f[array_rand($f)] : $m[array_rand($m)];
    $second = $m[array_rand($m)]; 
    $last = $l[array_rand($l)];
    return "$first $second $last";
}

// --- 3. DATABASE SETUP & SEEDING ---
$setup_message = "";

try {
    $pdo = new PDO("mysql:host=$host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check and Create DB
    $stmt = $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$db_name'");
    if (!$stmt->fetchColumn()) {
        $pdo->exec("CREATE DATABASE $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE $db_name");

        // A. Create Tables
        $pdo->exec("CREATE TABLE colleges (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name_ar VARCHAR(255) NOT NULL,
            duration_years INT NOT NULL
        )");

        $pdo->exec("CREATE TABLE students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uni_id VARCHAR(20) NOT NULL UNIQUE,
            full_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            gpa DECIMAL(3, 2) NOT NULL,
            college_id INT NOT NULL,
            joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (college_id) REFERENCES colleges(id)
        )");

        $pdo->exec("CREATE TABLE lessons (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            content LONGTEXT NOT NULL,
            category VARCHAR(50)
        )");

        // B. Seed Colleges
        $colleges_list = [
            ['كلية الطب', 5],
            ['كلية التمريض', 4],
            ['كلية علوم حاسوب وتقانة معلومات', 4],
            ['كلية طب الأسنان', 5],
            ['كلية علوم إدارية', 4],
            ['كلية الصيدلة', 5],
            ['كلية العلاقات الدبلوماسية', 4]
        ];
        $ins_col = $pdo->prepare("INSERT INTO colleges (name_ar, duration_years) VALUES (?, ?)");
        foreach ($colleges_list as $col) { $ins_col->execute($col); }

        // C. Seed Students (Large Dataset)
        $ins_std = $pdo->prepare("INSERT INTO students (uni_id, full_name, email, gpa, college_id) VALUES (?, ?, ?, ?, ?)");
        for ($c_id = 1; $c_id <= 7; $c_id++) {
            $count = rand(60, 90); 
            for ($i = 0; $i < $count; $i++) {
                $u_id = date('Y') . sprintf('%02d', $c_id) . sprintf('%03d', $i);
                $name = generateArabName($first_names_male, $first_names_female, $last_names);
                $email = "std_" . $u_id . "@uni.edu.sd";
                $gpa = rand(200, 400) / 100;
                $ins_std->execute([$u_id, $name, $email, $gpa, $c_id]);
            }
        }

        // D. Seed Detailed Lesson Content (From Uploaded Files)
        $lessons_data = [
            [
                'Introduction & History', 'intro', 
                '<h3>History of the Internet</h3>
                <p>The internet began as <strong>ARPANET</strong> in 1969, funded by the US government for academic/scientific purposes. [cite_start]It started small with a handful of connected campuses and grew to hundreds by the early 1980s[cite: 585, 586].</p>
                [cite_start]<p>By 1981, the <strong>TCP/IP</strong> (Transmission Control Protocol / Internet Protocol) suite was adopted to unify these disparate networks[cite: 590].</p>
                
                <h3>Core Web Features</h3>
                <p>Tim Berners-Lee developed the main features of the WWW:</p>
                <ul>
                    <li><strong>URL:</strong> To uniquely identify a resource.</li>
                    <li><strong>HTTP:</strong> Protocol to describe requests/responses.</li>
                    <li><strong>HTML:</strong> To publish documents.</li>
                    [cite_start]<li><strong>Web Server & Browser:</strong> Software to respond to requests and display HTML [cite: 593-598].</li>
                </ul>', 
                'Basics'
            ],
            [
                'Protocols & Architecture', 'protocols',
                '<h3>The Client-Server Model</h3>
                <p>The web relies on the Client-Server model. The <strong>Server</strong> is a computer agent active 24/7 listening for queries. [cite_start]The <strong>Client</strong> (browser) makes requests and receives responses (HTML, images, etc.) [cite: 653-655].</p>
                
                <h3>IP Addresses & DNS</h3>
                <p>Every device has a unique <strong>IP Address</strong> (e.g., 142.108.149.36). [cite_start]IPv4 uses 32-bits (approx 4.2 billion addresses), while IPv6 uses 128-bits[cite: 630, 636, 640].</p>
                [cite_start]<p>The <strong>DNS (Domain Name System)</strong> maps human-readable names (www.google.com) to these IP addresses so users don\'t have to remember numbers[cite: 697].</p>

                <h3>HTTP Protocol</h3>
                <p>HTTP establishes a TCP connection on port 80. It defines methods like:</p>
                <ul>
                    <li><strong>GET:</strong> Requests data. Visible in URL. Can be bookmarked. Size limit exists.</li>
                    <li><strong>POST:</strong> Submits data (like forms). Hidden in request body. Secure for passwords. [cite_start]No size limit [cite: 712, 854-864].</li>
                </ul>',
                'Networking'
            ],
            [
                'HTML Tables & Forms', 'html',
                '<h3>HTML Tables</h3>
                <p>Tables display data in grids. Key elements:</p>
                <ul>
                    <li><code>&lt;table&gt;</code>: Container.</li>
                    <li><code>&lt;tr&gt;</code>: Table Row.</li>
                    <li><code>&lt;td&gt;</code>: Table Data (cell).</li>
                    [cite_start]<li><code>&lt;th&gt;</code>: Table Header (bold/centered)[cite: 767, 780].</li>
                </ul>
                [cite_start]<p>To merge cells, use <code>colspan="2"</code> or <code>rowspan="2"</code> attributes[cite: 798].</p>

                <h3>HTML Forms</h3>
                <p>Forms collect user input. The <code>&lt;form&gt;</code> element uses two main attributes:</p>
                <ul>
                    <li><strong>action:</strong> The URL of the server-side script to process data.</li>
                    [cite_start]<li><strong>method:</strong> How to send data (GET/POST)[cite: 850, 851].</li>
                </ul>
                <h4>Input Controls</h4>
                <ul>
                    <li><code>&lt;input type="text"&gt;</code>: Single line text.</li>
                    <li><code>&lt;input type="password"&gt;</code>: Masked characters.</li>
                    <li><code>&lt;input type="radio"&gt;</code>: Select one from a group.</li>
                    [cite_start]<li><code>&lt;input type="checkbox"&gt;</code>: Yes/No selection [cite: 896-941].</li>
                    [cite_start]<li><strong>HTML5 Types:</strong> <code>date</code>, <code>email</code>, <code>color</code>, <code>range</code> provide auto-validation[cite: 974].</li>
                </ul>',
                'Frontend'
            ],
            [
                'CSS Styling', 'css',
                '<h3>What is CSS?</h3>
                [cite_start]<p>CSS (Cascading Style Sheets) describes the presentation of HTML (fonts, colors, layout)[cite: 1054]. It can be located:</p>
                <ol>
                    <li><strong>Inline:</strong> Inside the HTML tag (style attribute).</li>
                    <li><strong>Embedded:</strong> Inside the <code>&lt;head&gt;</code> tag.</li>
                    [cite_start]<li><strong>External:</strong> In a separate .css file (Best for maintainability)[cite: 1260, 1276].</li>
                </ol>

                <h3>The Box Model</h3>
                <p>Every HTML element is a box consisting of:</p>
                <div style="background:#eee; padding:10px; border:1px solid #333; width:200px; text-align:center;">
                    Margin (Outside)
                    <div style="border:2px solid #666; background:#ccc; padding:10px;">
                        Border
                        <div style="background:#fff; border:1px dashed #999; padding:5px;">
                            Padding<br>Content
                        </div>
                    </div>
                </div>
                [cite_start]<p>Width/Height refers to the content area, not including padding or border[cite: 1403].</p>

                <h3>Selectors</h3>
                <ul>
                    <li><strong>Element:</strong> <code>h1 { color: red; }</code></li>
                    <li><strong>Class (.):</strong> <code>.menu { font-size: 12px; }</code> (Multiple elements)</li>
                    <li><strong>ID (#):</strong> <code>#header { width: 100%; [cite_start]}</code> (Unique element) [cite: 1291-1305].</li>
                </ul>',
                'Frontend'
            ],
            [
                'JavaScript Basics', 'js',
                '<h3>Client-Side Scripting</h3>
                <p>JavaScript is a dynamically typed, object-oriented language that runs in the browser. [cite_start]It offloads processing from the server to the client, making pages faster and more interactive[cite: 122, 135].</p>

                <h3>Syntax & DOM</h3>
                <ul>
                    [cite_start]<li><strong>Variables:</strong> Defined using <code>var</code>. e.g., <code>var x = 10;</code>[cite: 193].</li>
                    <li><strong>DOM:</strong> The Document Object Model allows JS to access and change HTML elements.</li>
                    [cite_start]<li><strong>Events:</strong> Actions like <code>onclick</code>, <code>onmouseover</code>, or <code>onsubmit</code> trigger JS functions[cite: 359, 377].</li>
                </ul>

                <h3>Validation Example</h3>
                <p>JS is often used to pre-validate forms before submission to save server resources:</p>
                <pre>
function validate() {
  var x = document.getElementById("email").value;
  if (x == "") {
    alert("Email is required");
    return false;
  }
[cite_start]}</pre> [cite: 452]',
                'Frontend'
            ],
            [
                'Server-Side (PHP)', 'php',
                '<h3>Server-Side Development</h3>
                <p>Server-side scripts (like PHP) run on the web server. [cite_start]They generate dynamic HTML based on databases or logic before sending it to the browser[cite: 1551].</p>
                [cite_start]<p><strong>LAMP Stack:</strong> Linux (OS), Apache (Server), MySQL (DB), PHP (Language)[cite: 1599].</p>

                <h3>PHP Syntax</h3>
                <ul>
                    [cite_start]<li>Code is enclosed in <code>&lt;?php ... ?&gt;</code> tags[cite: 1656].</li>
                    [cite_start]<li>Variables start with <strong>$</strong> (e.g., <code>$count = 10;</code>)[cite: 1682].</li>
                    [cite_start]<li>Strings are concatenated with a dot <strong>(.)</strong>[cite: 1711].</li>
                </ul>

                <h3>Arrays & Loops</h3>
                <p>PHP excels at handling data using arrays and loops, identical to C/Java syntax:</p>
                <pre>
$names = ["Ali", "Sara"];
foreach ($names as $n) {
    echo "Hello " . $n;
}</pre>

                <h3>Include Files</h3>
                [cite_start]<p>Use <code>include "file.php";</code> to insert content (like a header or footer) into multiple pages, improving maintainability[cite: 1803].</p>',
                'Backend'
            ]
        ];

        $ins_les = $pdo->prepare("INSERT INTO lessons (title, slug, content, category) VALUES (?, ?, ?, ?)");
        foreach ($lessons_data as $l) { $ins_les->execute($l); }

        $setup_message = "✅ System Installed! Database initialized with University Data & Detailed Course Content.";
    } else {
        $pdo->exec("USE $db_name");
    }
} catch (PDOException $e) { die("DB Error: " . $e->getMessage()); }

// --- 4. ROUTING & CONTROLLER ---
$page = $_GET['page'] ?? 'home';
$active_lesson = null;

// Fetch lessons for sidebar
$lessons_list = $pdo->query("SELECT * FROM lessons")->fetchAll(PDO::FETCH_ASSOC);

// Fetch Colleges for dashboard
$colleges_list = $pdo->query("SELECT * FROM colleges")->fetchAll(PDO::FETCH_ASSOC);

if ($page === 'lesson' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $active_lesson = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- 5. SQL PLAYGROUND HANDLER ---
$sql_result = null;
$sql_error = null;
$query_to_run = "SELECT s.full_name, s.gpa, c.name_ar FROM students s JOIN colleges c ON s.college_id = c.id LIMIT 5"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sql_query'])) {
    $query_to_run = $_POST['sql_query'];
    try {
        $check = strtoupper(trim($query_to_run));
        if (strpos($check, 'SELECT') === 0 || strpos($check, 'SHOW') === 0 || strpos($check, 'DESC') === 0) {
            $stmt = $pdo->query($query_to_run);
            $sql_result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $rows = $pdo->exec($query_to_run);
            $sql_result = "✅ Operation successful. Rows affected: $rows";
        }
    } catch (Exception $e) { $sql_error = $e->getMessage(); }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Systems Course</title>
    <style>
        :root { --pri: #2c3e50; --sec: #2980b9; --bg: #ecf0f1; --txt: #2c3e50; --accent: #e74c3c; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg); display: flex; min-height: 100vh; color: var(--txt); }
        
        /* Sidebar */
        .sidebar { width: 260px; background: var(--pri); color: #ecf0f1; position: fixed; height: 100%; overflow-y: auto; }
        .sidebar-header { padding: 20px; text-align: center; background: rgba(0,0,0,0.2); border-bottom: 1px solid #34495e; }
        .sidebar-header h3 { margin: 0; font-weight: 300; letter-spacing: 1px; }
        .menu { list-style: none; padding: 0; margin: 0; }
        .menu li a { display: block; padding: 12px 20px; color: #bdc3c7; text-decoration: none; border-left: 4px solid transparent; transition: 0.2s; }
        .menu li a:hover, .menu li a.active { background: rgba(255,255,255,0.1); color: #fff; border-left-color: var(--sec); }
        .menu-label { padding: 15px 20px 5px; font-size: 0.75rem; text-transform: uppercase; color: #7f8c8d; font-weight: bold; letter-spacing: 1px; }

        /* Main */
        .main { margin-left: 260px; padding: 40px; flex: 1; width: 100%; }
        .card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; border-top: 4px solid var(--sec); }
        
        /* Content Styling */
        h1, h2, h3 { color: var(--pri); }
        h2 { border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .lesson-content p { line-height: 1.7; margin-bottom: 15px; font-size: 1.05rem; }
        .lesson-content ul, .lesson-content ol { margin-bottom: 15px; padding-left: 20px; }
        .lesson-content li { margin-bottom: 8px; }
        .lesson-content code { background: #f7f7f7; padding: 2px 6px; border-radius: 4px; color: #c7254e; font-family: monospace; }
        .lesson-content pre { background: #2d3436; color: #f1f2f6; padding: 15px; border-radius: 5px; overflow-x: auto; font-family: monospace; }
        
        /* Diagrams */
        .diagram-box { display: flex; justify-content: space-around; align-items: center; background: #f8f9fa; padding: 20px; margin: 20px 0; border: 1px dashed #ccc; }
        .node { background: var(--pri); color: white; padding: 8px 15px; border-radius: 4px; font-weight: bold; }
        .arrow { color: var(--accent); font-weight: bold; }

        /* SQL Lab */
        textarea { width: 100%; padding: 15px; background: #34495e; color: #2ecc71; font-family: monospace; border: none; border-radius: 5px; font-size: 1.1rem; }
        .btn { background: var(--sec); color: white; border: none; padding: 12px 25px; font-size: 1rem; cursor: pointer; border-radius: 4px; margin-top: 10px; }
        .btn:hover { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9rem; }
        th { background: var(--sec); color: white; padding: 12px; text-align: left; }
        td { border: 1px solid #ddd; padding: 10px; }
        tr:nth-child(even) { background: #f9f9f9; }

        .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>WEB SYSTEMS</h3>
            <small>University Course App</small>
        </div>
        <ul class="menu">
            <li><a href="?page=home" class="<?= $page=='home'?'active':'' ?>">🏠 Dashboard</a></li>
            
            <li class="menu-label">Course Modules</li>
            <?php foreach ($lessons_list as $l): ?>
                <li>
                    <a href="?page=lesson&id=<?= $l['id'] ?>" class="<?= ($page=='lesson' && $_GET['id']==$l['id'])?'active':'' ?>">
                        📖 <?= htmlspecialchars($l['title']) ?>
                    </a>
                </li>
            <?php endforeach; ?>

            <li class="menu-label">Practical</li>
            <li><a href="?page=sql-lab" class="<?= $page=='sql-lab'?'active':'' ?>">🛠️ SQL Playground</a></li>
        </ul>
    </aside>

    <main class="main">
        <?php if ($setup_message): ?>
            <div class="alert success"><?= $setup_message ?></div>
        <?php endif; ?>

        <?php if ($page === 'home'): ?>
            <div class="card">
                <h1>Welcome to Web Systems</h1>
                <p>Select a module from the sidebar to begin learning. The content is strictly based on the course curriculum.</p>
                
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:20px; margin-top:30px;">
                    <div style="background:#f8f9fa; padding:20px; border-radius:5px; border-left:4px solid var(--sec);">
                        <h3>University Database</h3>
                        <p><strong>7 Colleges</strong><br>Students: ~600 (Random Arab Names)</p>
                    </div>
                    <div style="background:#f8f9fa; padding:20px; border-radius:5px; border-left:4px solid var(--accent);">
                        <h3>Status</h3>
                        <p><strong>PHP:</strong> Running<br><strong>DB:</strong> Connected</p>
                    </div>
                </div>

                <h3>Available Colleges in Database</h3>
                <ul style="list-style:none; padding:0; display:grid; grid-template-columns: repeat(2, 1fr);">
                    <?php foreach($colleges_list as $c): ?>
                        <li style="padding:5px 0;">🏛️ <?= htmlspecialchars($c['name_ar']) ?> (<?= $c['duration_years'] ?> Years)</li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php elseif ($page === 'lesson' && $active_lesson): ?>
            <div class="card">
                <span style="background:var(--pri); color:#fff; padding:3px 8px; border-radius:3px; font-size:0.8rem; text-transform:uppercase;"><?= htmlspecialchars($active_lesson['category']) ?></span>
                <h1 style="margin-top:10px; font-size:2rem;"><?= htmlspecialchars($active_lesson['title']) ?></h1>
                <hr>
                <div class="lesson-content">
                    <?= $active_lesson['content'] // Trusted content from seeding ?>
                </div>
            </div>

        <?php elseif ($page === 'sql-lab'): ?>
            <div class="card" style="border-top-color: var(--accent);">
                <h2>🛠️ University SQL Playground</h2>
                <p>Practice SQL on the real <strong>Students</strong> and <strong>Colleges</strong> database. All commands (SELECT, INSERT, UPDATE, DELETE) are allowed.</p>
                
                <div style="background:#fff3cd; color:#856404; padding:15px; border-radius:5px; margin-bottom:20px;">
                    <strong>Schema Hint:</strong><br>
                    <code>students</code> (id, uni_id, full_name, email, gpa, college_id)<br>
                    <code>colleges</code> (id, name_ar, duration_years)
                </div>

                <form method="POST">
                    <label style="font-weight:bold;">Enter SQL Query:</label>
                    <textarea name="sql_query" rows="5" spellcheck="false"><?= htmlspecialchars($query_to_run) ?></textarea>
                    <button type="submit" class="btn">Execute Query</button>
                </form>

                <?php if ($sql_error): ?>
                    <div class="alert error" style="margin-top:20px;">❌ <?= htmlspecialchars($sql_error) ?></div>
                <?php elseif (is_string($sql_result)): ?>
                    <div class="alert success" style="margin-top:20px;"><?= htmlspecialchars($sql_result) ?></div>
                <?php elseif (is_array($sql_result)): ?>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <?php if(!empty($sql_result)) foreach(array_keys($sql_result[0]) as $h): ?>
                                        <th><?= htmlspecialchars($h) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($sql_result as $row): ?>
                                    <tr>
                                        <?php foreach($row as $val): ?>
                                            <td><?= htmlspecialchars($val) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <p style="color:#7f8c8d; font-size:0.9rem; margin-top:10px;"><?= count($sql_result) ?> rows returned.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>