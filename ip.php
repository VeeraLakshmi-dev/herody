<?php
$ch = curl_init('https://ifconfig.me/ip');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4); // force IPv4
$ip = curl_exec($ch);
curl_close($ch);

echo trim($ip);
