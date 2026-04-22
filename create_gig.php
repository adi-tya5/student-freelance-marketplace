<?php
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'freelancer') {
    setFlash('error', 'Access denied. Freelancers only.');
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$success = $error = '';

if ($_POST) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $category = sanitize($_POST['category']);
    $skills = sanitize($_POST['skills']);

    if (empty($title) || empty($description) || $price <= 0 || empty($category)) {
        $error = 'All fields required';
    } else {
        $portfolio_image = '';
        if (isset($_FILES['portfolio']) && $_FILES['portfolio']['error'] == 0) {
            $upload_dir = 'assets/uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $file_extension = pathinfo($_FILES['portfolio']['name'], PATHINFO_EXTENSION);
            $portfolio_image = uniqid() . '.' . $file_extension;
            if (move_uploaded_file($_FILES['portfolio']['tmp_name'], $upload_dir . $portfolio_image)) {
                // Image uploaded
            } else {
                $error = 'Image upload failed';
            }
        }

        if (empty($error)) {
            $stmt = $pdo->prepare("INSERT INTO gigs (user_id, title, description, price, category, skills, portfolio_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $title, $description, $price, $category, $skills, $portfolio_image])) {
                setFlash('success', 'Gig created successfully!');
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Failed to create gig';
            }
        }
    }
}

$page_title = 'Create Gig';
include 'header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h1>Create New Gig</h1>
        <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Suggested Title</label>
                <input type="text" id="suggestedTitle" class="form-control" readonly placeholder="Select skills to get suggestions...">
            </div>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Title <small>(customize suggestion)</small></label>
                        <input type="text" name="title" id="gigTitle" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" id="category" class="form-select">
                    <option value="webdev">Web Development</option>
                    <option value="design">Design</option>
                    <option value="video">Video Editing</option>
                    <option value="writing">Writing</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Skills (hold Ctrl/Cmd to select multiple)</label>
                <select name="skills[]" id="skills" class="form-select" multiple size="4">
                    <option value="html">HTML/CSS</option>
                    <option value="javascript">JavaScript</option>
                    <option value="react">React</option>
                    <option value="php">PHP</option>
                    <option value="java">Java</option>
                    <option value="python">Python</option>
                    <option value="photoshop">Photoshop</option>
                    <option value="figma">Figma</option>
                    <option value="premiere">Premiere Pro</option>
                    <option value="wordpress">WordPress</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" rows="5" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Portfolio Image (optional)</label>
                <input type="file" name="portfolio" accept="image/*" class="form-control">
                <div class="form-text">JPG, PNG up to 5MB</div>
            </div>

            <button type="submit" class="btn btn-success btn-lg">Create Gig</button>
            <a href="dashboard.php" class="btn btn-secondary btn-lg ms-2">Cancel</a>
        </form>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>How Suggestions Work</h5>
            </div>
            <div class="card-body">
                <p>Select your skills → Get auto gig title suggestions!</p>
                <ul class="list-unstyled">
                    <li><strong>Java + HTML</strong> → "Build Websites"</li>
                    <li><strong>Photoshop + Figma</strong> → "Logo Design"</li>
                    <li><strong>Premiere + Video</strong> → "Video Editing"</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Skill to gig suggestion mapping
const skillSuggestions = {
    'html': ['Build Landing Pages', 'Create Static Sites'],
    'javascript': ['Interactive Web Apps', 'React Components'],
    'java': ['Backend APIs', 'Android Apps'],
    'python': ['Data Analysis', 'Web Scrapers'],
    'photoshop': ['Photo Editing', 'Banners'],
    'figma': ['UI/UX Design', 'Prototypes'],
    'premiere': ['Video Editing', 'YouTube Clips']
};

document.getElementById('skills').addEventListener('change', function() {
    const selected = Array.from(this.selectedOptions).map(opt => opt.value);
    const suggestions = new Set();
    
    selected.forEach(skill => {
        if (skillSuggestions[skill]) {
            skillSuggestions[skill].forEach(sugg => suggestions.add(sugg));
        }
    });
    
    const title = Array.from(suggestions)[0] || 'Custom Gig Title';
    document.getElementById('suggestedTitle').value = title;
    document.getElementById('gigTitle').value = title;
});

document.getElementById('gigTitle').addEventListener('input', function() {
    document.getElementById('suggestedTitle').value = this.value + ' (customized)';
});
</script>

<?php include 'footer.php'; ?>

