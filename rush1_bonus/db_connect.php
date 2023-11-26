<<<<<<< HEAD
<?php 
$db_host = '127.0.0.1'; 
=======
<?php
  $db_host = '127.0.0.1';
>>>>>>> cec6cc43ad7250a34f34a5cc8a55d5dec5045aec
  $db_user = 'root';
  $db_password = 'root';
  $db_db = 'information_schema';
  $db_port = 8889;

  $mysqli = new mysqli(
    $db_host,
    $db_user,
    $db_password,
    $db_db,
<<<<<<< HEAD
  $db_port
  );
  
=======
	$db_port
  );
	
>>>>>>> cec6cc43ad7250a34f34a5cc8a55d5dec5045aec
  if ($mysqli->connect_error) {
    echo 'Errno: '.$mysqli->connect_errno;
    echo '<br>';
    echo 'Error: '.$mysqli->connect_error;
    exit();
  }

  echo 'Success: A proper connection to MySQL was made.';
  echo '<br>';
  echo 'Host information: '.$mysqli->host_info;
  echo '<br>';
  echo 'Protocol version: '.$mysqli->protocol_version;

  $mysqli->close();
<<<<<<< HEAD
  
=======
?>
>>>>>>> cec6cc43ad7250a34f34a5cc8a55d5dec5045aec
