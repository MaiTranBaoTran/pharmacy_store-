<?php
echo "Admin: " . password_hash('Admin@12345', PASSWORD_DEFAULT);
echo "<br><br>";
echo "BaoTran: " . password_hash('123456', PASSWORD_DEFAULT);