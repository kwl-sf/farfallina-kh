<?php
// معالجة الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 0);

session_start();

// تحديد مسار ملف البيانات
$dataFile = 'data.json';

// بيانات المدير (admin) - غير ظاهرة للزوار
$ADMIN_USERNAME = 'farfallin_kh';
$ADMIN_PASSWORD = 'farfallin2026'; // 🔑 غيّر كلمة المرور هنا فقط

// دالة لقراءة البيانات مع معالجة الأخطاء
function loadData($file) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode(['posts' => []]));
    }
    $content = file_get_contents($file);
    $data = json_decode($content, true);
    
    if (!isset($data['posts']) || !is_array($data['posts'])) {
        $data = ['posts' => []];
    }
    return $data;
}

// دالة لحفظ البيانات
function saveData($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

// التحقق من تسجيل الدخول
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if ($username === $ADMIN_USERNAME && $password === $ADMIN_PASSWORD) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;
            header('Location: index.php');
            exit;
        } else {
            $login_error = '❌ Invalid username or password!';
        }
    }
    
    // معالجة تسجيل الخروج
    if (isset($_POST['logout'])) {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}

// تحميل البيانات (دائماً)
$data = loadData($dataFile);
$posts = $data['posts'] ?? [];

// معالجة إضافة بوست جديد (فقط للمدير)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_post' && isLoggedIn()) {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $uploadPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $newPost = [
                'id' => time(),
                'image' => $uploadPath,
                'caption' => $_POST['caption'] ?? '',
                'category' => $_POST['category'] ?? 'Flowers',
                'location' => $_POST['location'] ?? '',
                'date' => date('Y-m-d H:i:s'),
                'likes' => 0
            ];
            
            $data['posts'][] = $newPost;
            saveData($dataFile, $data);
            
            $data = loadData($dataFile);
            $posts = $data['posts'] ?? [];
            
            $success_message = '✅ Post added successfully!';
        }
    }
}

// معالجة حذف البوست (فقط للمدير)
if (isset($_GET['delete']) && is_numeric($_GET['delete']) && isLoggedIn()) {
    $id = (int)$_GET['delete'];
    foreach ($data['posts'] as $key => $post) {
        if ($post['id'] === $id) {
            if (file_exists($post['image'])) {
                unlink($post['image']);
            }
            unset($data['posts'][$key]);
            break;
        }
    }
    $data['posts'] = array_values($data['posts']);
    saveData($dataFile, $data);
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="theme-color" content="#fafafa">
    <meta name="description" content="Nature photography 🌿 | Capturing the beauty of the world">
    <title>farfallina_kh 🦋🌿</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div class="header-content">
                <div class="logo">
                    <h1>🌿 farfallina_kh 🦋</h1>
                </div>
                <div class="header-actions">
                    <?php if (isLoggedIn()): ?>
                        <!-- أزرار الأدمن فقط -->
                        <form method="POST" style="display:inline;">
                            <button type="submit" name="logout" class="logout-btn" title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                        <button id="addPostBtn" class="add-btn" title="Add Post">
                            <i class="fas fa-plus"></i>
                        </button>
                    <?php else: ?>
                        <!-- زر تسجيل الدخول للزوار -->
                        <button id="loginLink" class="login-link" title="Login">
                            <i class="fas fa-user"></i>
                        </button>
                    <?php endif; ?>
                    <button id="themeToggle" class="theme-btn" title="Toggle Theme">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Profile Section (يظهر للجميع) -->
        <section class="profile">
            <div class="profile-header">
                <div class="profile-avatar">
                    <img src="profile.jpg" alt="farfallina_kh 🦋" onerror="this.src='https://ui-avatars.com/api/?name=farfallin_kh&background=4CAF50&color=fff&size=150'">
                </div>
                <div class="profile-info">
                    <div class="profile-name-row">
                        <h2>farfallina_kh 🦋</h2>
                        <?php if (isLoggedIn()): ?>
                            <span class="admin-badge">👑 Admin</span>
                        <?php endif; ?>
                    </div>
                    <p class="bio">Nature photography 🌿 | Capturing the beauty of the world</p>
                    <div class="profile-stats">
                        <span><strong><?php echo count($posts); ?></strong> posts</span>
                    </div>
                    <a href="https://www.instagram.com/farfallina_kh" target="_blank" class="insta-link">
                        <i class="fab fa-instagram"></i> Follow on Instagram
                    </a>
                </div>
            </div>
        </section>

        <!-- Success Message -->
        <?php if (isset($success_message)): ?>
            <div class="success-message"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <!-- Filter Section (يظهر للجميع) -->
        <section class="filters">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="Flowers">🌸 Flowers</button>
            <button class="filter-btn" data-filter="Sky">☁️ Sky</button>
            <button class="filter-btn" data-filter="Sea">🌊 Sea</button>
            <button class="filter-btn" data-filter="Trees">🌳 Trees</button>
        </section>

        <!-- Posts Grid (يظهر للجميع) -->
        <section class="posts-grid" id="postsGrid">
            <?php if (count($posts) > 0): ?>
                <?php foreach (array_reverse($posts) as $post): ?>
                    <div class="post-item" data-category="<?php echo htmlspecialchars($post['category'] ?? 'Flowers'); ?>" data-id="<?php echo $post['id']; ?>">
                        <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['caption'] ?? 'Post'); ?>" loading="lazy">
                        <div class="post-overlay">
                            <div class="post-actions">
                                <span><i class="far fa-heart"></i> <?php echo $post['likes'] ?? 0; ?></span>
                                <?php if (isLoggedIn()): ?>
                                    <!-- زر الحذف يظهر فقط للأدمن -->
                                    <a href="?delete=<?php echo $post['id']; ?>" onclick="return confirm('Delete this post?')" class="delete-btn">
                                        <i class="far fa-trash-alt"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-camera"></i>
                    <p>No posts yet. Add your first nature photo!</p>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- Login Modal (للأدمن فقط - بدون عرض بيانات الدخول) -->
    <div id="loginModal" class="modal">
        <div class="modal-content login-box">
            <span class="close-modal">&times;</span>
            <div class="login-icon">🔐</div>
            <h2>Admin Login</h2>
            <?php if (isset($login_error)): ?>
                <div class="error-message"><?php echo $login_error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="login-btn">
                    <i class="fas fa-lock"></i> Login
                </button>
            </form>
            <!-- ✅ تم إزالة النص الذي يظهر اسم المستخدم وكلمة المرور -->
        </div>
    </div>

    <!-- Add Post Modal (يظهر فقط للأدمن) -->
    <?php if (isLoggedIn()): ?>
    <div id="addPostModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>📸 Add New Post</h2>
            <form action="index.php" method="POST" enctype="multipart/form-data" id="addPostForm">
                <input type="hidden" name="action" value="add_post">
                
                <div class="form-group">
                    <label>📷 Image</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                
                <div class="form-group">
                    <label>✏️ Caption</label>
                    <textarea name="caption" rows="3" placeholder="Write a caption..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>🏷️ Category</label>
                    <select name="category" required>
                        <option value="Flowers">🌸 Flowers</option>
                        <option value="Sky">☁️ Sky</option>
                        <option value="Sea">🌊 Sea</option>
                        <option value="Trees">🌳 Trees</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>📍 Location</label>
                    <input type="text" name="location" placeholder="Where was this taken?">
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-cloud-upload-alt"></i> Post
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Post Detail Modal (يظهر للجميع) -->
    <div id="postDetailModal" class="modal">
        <div class="modal-content post-detail">
            <span class="close-modal">&times;</span>
            <div id="postDetailContent">
                <!-- سيتم تعبئته بواسطة JavaScript -->
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>