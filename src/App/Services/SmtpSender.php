<?php
namespace App\Services;

class SmtpSender {
    public static function send($to, $subject, $body) {
        $host = SMTP_HOST;
        $user = SMTP_USER;
        $pass = SMTP_PASS;
        $port = SMTP_PORT;

        $timeout = 30;
        $localhost = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $newLine = "\r\n";

        // Connect to server
        $socket = @fsockopen("ssl://" . $host, $port, $errno, $errstr, $timeout);
        if (!$socket) {
            echo "SMTP Connection Error: $errstr ($errno)<br>";
            return false;
        }

        $getResponse = function($socket) {
            $res = "";
            while ($str = fgets($socket, 515)) {
                $res .= $str;
                if (substr($str, 3, 1) == " ") break;
            }
            return $res;
        };

        $sendComm = function($socket, $cmd) use ($newLine, $getResponse) {
            fputs($socket, $cmd . $newLine);
            return $getResponse($socket);
        };

        $getResponse($socket);
        $sendComm($socket, "EHLO $localhost");
        $authRes = $sendComm($socket, "AUTH LOGIN");
        
        $userRes = $sendComm($socket, base64_encode($user));
        $passRes = $sendComm($socket, base64_encode($pass));

        if (strpos($passRes, '235') === false) {
             echo "SMTP Authentication Failed: $passRes<br>";
             return false;
        }

        $sendComm($socket, "MAIL FROM: <$user>");
        $sendComm($socket, "RCPT TO: <$to>");
        $sendComm($socket, "DATA");

        $headers = "MIME-Version: 1.0" . $newLine;
        $headers .= "Content-type: text/html; charset=UTF-8" . $newLine;
        $headers .= "To: <$to>" . $newLine;
        $headers .= "From: Acharya Rajeev Kaushik <$user>" . $newLine;
        $headers .= "Subject: $subject" . $newLine;
        $headers .= "Date: " . date("r") . $newLine;

        fputs($socket, $headers . $newLine . $body . $newLine . "." . $newLine);
        $finalRes = $getResponse($socket);
        
        $sendComm($socket, "QUIT");
        fclose($socket);

        return true;
    }
}
