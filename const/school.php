<?php
function define_school_constants_from_row($row) {
    if (!defined('WBName')) {
        DEFINE('WBName', !empty($row[1]) ? $row[1] : 'MUBENDE SRMS');
    }
    if (!defined('WBLogo')) {
        DEFINE('WBLogo', !empty($row[2]) ? $row[2] : 'school_logo1761817014.png');
    }
    if (!defined('WBResSys')) {
        DEFINE('WBResSys', isset($row[3]) ? $row[3] : '1');
    }
    if (!defined('WBResAvi')) {
        DEFINE('WBResAvi', isset($row[4]) ? $row[4] : '1');
    }
}

try
{
    $conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM tbl_school LIMIT 1");
    $stmt->execute();
    $result = $stmt->fetchAll();
    if (!empty($result)) {
        define_school_constants_from_row($result[0]);
    }
}
catch(PDOException $e)
{
}

if (!defined('WBName')) {
    DEFINE('WBName', 'MUBENDE SRMS');
}
if (!defined('WBLogo')) {
    DEFINE('WBLogo', 'school_logo1761817014.png');
}
if (!defined('WBResSys')) {
    DEFINE('WBResSys', '1');
}
if (!defined('WBResAvi')) {
    DEFINE('WBResAvi', '1');
}
?>
