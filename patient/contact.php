<?php

include '../assests/connection.php';

session_start();
if (isset($_POST['send'])) {

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
    $msg = filter_var($_POST['msg'], FILTER_SANITIZE_STRING);

    // Check if the message already exists
    $select_message = $database->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
    if ($select_message === false) {
        die('Prepare failed: ' . htmlspecialchars($database->error));
    }

    $select_message->bind_param("ssss", $name, $email, $number, $msg);
    $select_message->execute();
    $select_message->store_result();

    if ($select_message->num_rows > 0) {
        $message[] = 'Message already sent!';
    } else {
        // 👇 Set user_id to NULL (or you can use 0 if you want)
        $user_id = NULL;

        $insert_message = $database->prepare("INSERT INTO `messages` (user_id, name, email, number, message) VALUES (?, ?, ?, ?, ?)");
        if ($insert_message === false) {
            die('Prepare failed: ' . htmlspecialchars($database->error));
        }

        // 👇 Use 'i' for integer (user_id can be NULL) and 's' for the rest
        $insert_message->bind_param("issss", $user_id, $name, $email, $number, $msg);
        $insert_message->execute();

        $message[] = 'Message sent successfully!';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Care Compass Hospitals</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="..//css/header.css">
    <link rel="stylesheet" href="..//css/contact.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="..//css/footer.css">
    <link rel="shortcut icon" type="image/x-icon" href="/img/fav.png">

</head>
<body>
   
<!-- header section starts  -->
<?php include("../components/header.php"); ?>
<!-- header section ends -->

<div class="heading">
    <h3>contact us</h3>
    <p><a href="index.php">home</a> <span> / contact</span></p>
</div>

<!-- contact section starts  -->
<section class="contact">
    <div class="row">
        <div class="image">
            <img src="..//img/contact-imga.jpg" alt="">
        </div>

        <form action="" method="post">
            <h3>tell us something!</h3>
            <input type="text" name="name" maxlength="50" class="box" placeholder="enter your name" required>
            <input type="number" name="number" min="0" max="9999999999" class="box" placeholder="enter your number" required maxlength="10">
            <input type="email" name="email" maxlength="50" class="box" placeholder="enter your email" required>
            <textarea name="msg" class="box" required placeholder="enter your message" maxlength="500" cols="30" rows="10"></textarea>
            <input type="submit" value="send message" name="send" class="btn">
        </form>
    </div>
</section>
<!-- contact section ends -->

<!-- footer section starts  -->
<?php include '../components/footer.php'; ?>
<!-- footer section ends -->

</body>
</html>