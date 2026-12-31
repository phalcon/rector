<?php

namespace App;

final class Report
{
    public function getUpper($helper): object
    {
        return $helper->newInstance('upper');
    }
}

?>
