<?php
$company = htmlspecialchars($_POSTPOST['company'], ENT_QUOTES);
print "会社名は" . $company . "ですね";