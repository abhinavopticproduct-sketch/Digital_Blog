<?php
require_once __DIR__ . "/config/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name && $email && $message) {

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email address";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO leads (name, email, message) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $name, $email, $message);

            if ($stmt->execute()) {
                $success = "Thank you! Your message has been sent.";
            } else {
                $error = "Something went wrong. Please try again.";
            }

            $stmt->close();
        }

    } else {
        $error = "All fields are required.";
    }
}
?>

<?php include "header.php"; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="mb-4 text-center">Contact Us</h2>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Your Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Your Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" rows="5" class="form-control" required></textarea>
                </div>

                <button class="btn btn-primary w-100">Send Message</button>

            </form>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>
