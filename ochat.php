<?php
    include 'thead.php';
    include 'dbconnect.php';
	$id=$_GET['id'];
	session_start();
	$mail=$_SESSION['email']; 
	// echo $id;
	// echo $mail;
?>
<style type="text/css">
		body {
			font-family: Arial, sans-serif;
		}
		.chat-box {
			border: 1px solid #ccc;
			border-radius: 5px;
			box-shadow: 0px 0px 5px #ccc;
			margin: 50px auto;
			max-width: 600px;
			padding: 20px;
		}
		.chat-box h2 {
			margin: 0px 0px 20px;
			text-align: center;
		}
		.chat-box .messages {
			max-height: 400px;
			overflow-y: scroll;
		}
		.chat-box .message {
  background-color: orange;
  border: 1px solid #ccc;
  border-radius: 5px;
  margin-bottom: 10px;
  padding: 10px;
  max-width: 70%;
  word-wrap: break-word;
}

		.chat-box .message.sent {
			background-color: #D7F9FF;
			align-self: flex-end;
		}
		.chat-box .message.received {
			background-color: #F2F2F2;
			align-self: flex-start;
		}
		.chat-box .message .meta {
			color: #777;
			font-size: 12px;
			margin-bottom: 5px;
		}
		.chat-box form {
			display: flex;
			margin-top: 20px;
		}
		.chat-box input[type="text"] {
			border: none;
			border-radius: 5px;
			box-shadow: 0px 0px 5px #ccc;
			flex-grow: 1;
			margin-right: 10px;
			padding: 10px;
		}
		.chat-box input[type="submit"] {
			background-color: #4CAF50;
			border: none;
			border-radius: 5px;
			color: white;
			cursor: pointer;
			padding: 10px 20px;
		}
		.chat-box .message.sent-by-me {
  background-color: red;
  align-self: flex-end;
  text-align: right;
}
	</style>
</head>
<body>
<?php
$my_id = $mail;

if (isset($_POST['message']) && !empty($_POST['message'])) {
	$message = mysql_real_escape_string($_POST['message']);
	$time = date('Y-m-d H:i:s');

	$sql = "INSERT INTO messages (senderid, receiverid, message, time) VALUES ('$mail', '$id', '$message', '$time')";
	$result = mysql_query($sql);

	if (!$result) {
		echo "Error: " . mysql_error();
	}
}

$sql = "SELECT * FROM (SELECT * FROM messages WHERE (senderid='$mail' AND receiverid='$id') OR (senderid='$id' AND receiverid='$mail') ORDER BY time DESC LIMIT 10) sub ORDER BY time ASC";
$result = mysql_query($sql);

$messages = '';

if ($result && mysql_num_rows($result) > 0) {
	while ($row = mysql_fetch_assoc($result)) {
		$class = ($row['senderid'] == $my_id) ? 'sent-by-me' : '';
		$messages .= '<div class="message ' . $class . '"><span class="meta"></span>' . $row['message'] . '</div>';
	}
} else {
	$messages = "No messages yet.";
}

mysql_close($conn);
?>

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
    
<div class="chat-box">
	<h2>Chat</h2>
	<div class="messages">
		<?php echo $messages; ?>
	</div>
	<form method="post">
		<input type="text" name="message" placeholder="Enter your message">
		<input type="submit" value="Send">
	</form>
</div>
</body>

</html>