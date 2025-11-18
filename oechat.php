<?php
include 'thead.php';
include 'dbconnect.php';

session_start();
$mail = $_SESSION['email'];

// Fetch the latest message for each user
$sql = "SELECT m.senderid, m.message, m.time 
        FROM messages m
        WHERE m.receiverid='$mail'
        GROUP BY m.senderid
        ORDER BY m.time DESC";
//echo $sql;
$result = mysql_query($sql);

$chats = '';

if ($result && mysql_num_rows($result) > 0) {
    while ($row = mysql_fetch_assoc($result)) {
        $senderId = $row['senderid'];
        $lastMessage = $row['message'];
        $time = $row['time'];
       
       
        //$username = $row['username'];
        $profileImage = "pic/Profile.png";

        $chats .= '<div class="chat-selection">';
        $chats .= '<div class="user-avatar">';
        $chats .= '<img src="assets/images/apply-bg.jpg " alt="IMAGE">';
        $chats .= '</div>';
        $chats .= '<div class="user-details">';
        //$chats .= '<h3>' . $username . '</h3>';
        $chats .= '<p style="color:red">' . $lastMessage . '</p>';
        $chats .= '<p style="color:red">Time: ' . $time . '</p>';
        $chats .= '<a href="ochat.php?id=' . $senderId . '">Go to Chat</a>';
        $chats .= '</div>';
        $chats .= '</div>';
    }
} else {
    $chats = "No chats available.";
}

mysql_close($conn);
?>

<style type="text/css">
    /* Your CSS styles here */
    .chat-selection {
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0px 0px 5px #ccc;
        margin: 20px;
        padding: 10px;
        display: flex;
        align-items: center;
    }

    .user-avatar img {
        border-radius: 50%;
        width: 50px;
        height: 50px;
        margin-right: 15px;
    }

    .user-details {
        flex-grow: 1;
    }

    .user-details h3 {
        margin: 0;
    }

    .chat-selection a {
        display: block;
        margin-top: 10px;
    }
</style>
</head>

<style>
        h1 {
            color: #fff;
        }
        .background-container {
            width: 100%; /* Full width */
            height: 800px; /* Set your desired height */
            background-image: url('./assets/images/apply-bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .content {
            text-align: center;
            color: #fff; /* Adjust color to ensure visibility against the background */
        }
    </style>

    <div class="background-container">
        <div class="content">
    

    <div class="home-page">
        <h2></h2>
        <?php echo $chats; ?>
    </div>
</body>

</html>
