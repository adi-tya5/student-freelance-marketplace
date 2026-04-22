<?php
require 'config.php';

if ($_SESSION['user_role'] ?? '' != 'client') {
    setFlash('error', 'Clients only');
    header('Location: index.php');
    exit;
}

$gig_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];

if (!$gig_id) {
    setFlash('error', 'Invalid gig');
    header('Location: gigs.php');
    exit;
}

// Get gig details
$stmt = $pdo->prepare("SELECT g.*, u.name as freelancer FROM gigs g JOIN users u ON g.user_id = u.id WHERE g.id = ?");
$stmt->execute([$gig_id]);
$gig = $stmt->fetch();
if (!$gig) {
    setFlash('error', 'Gig not found');
    header('Location: gigs.php');
    exit;
}

$success = $error = '';
if ($_POST) {
    $client_name = sanitize($_POST['client_name']);
    $message = sanitize($_POST['message']);
    
    if (empty($client_name) || empty($message)) {
        $error = 'All fields required';
    } elseif (strlen($message) < 10) {
        $error = 'Message too short';
    } else {
        $stmt = $pdo->prepare("INSERT INTO requests (gig_id, client_name, message) VALUES (?, ?, ?)");
        if ($stmt->execute([$gig_id, $client_name, $message])) {
            setFlash('success', 'Hire request sent! Freelancer will contact you.');
            header('Location: gigs.php');
            exit;
        } else {
            $error = 'Failed to send request';
        }
    }
}

$page_title = 'Hire ' . $gig['freelancer'];
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h3>Hire for "<?php echo sanitize($gig['title']); ?>"</h3>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><?php echo sanitize($gig['freelancer']); ?></h5>
                        <p class="text-muted">$<?php echo number_format($gig['price'], 2); ?></p>
                        <p><?php echo substr(sanitize($gig['description']), 0, 200); ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge bg-primary fs-6"><?php echo ucfirst($gig['category']); ?></span>
                    </div>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="client_name" class="form-control" value="<?php echo $_SESSION['user_name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Project Message</label>
                        <textarea name="message" rows="6" class="form-control" placeholder="Describe your project requirements, deadlines, budget..." required></textarea>
                        <div class="form-text">Be specific to get better responses</div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                        <button type="submit" class="btn btn-success btn-lg">Send Request (Free)</button>
                        <a href="gigs.php" class="btn btn-outline-secondary btn-lg">Back to Gigs</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

