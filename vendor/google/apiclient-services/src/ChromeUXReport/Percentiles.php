<?php


namespace Google\Service\ChromeUXReport;

class Percentiles extends \Google\Model
{
  
  public $p75;

  
  public function setP75($p75)
  {
    $this->p75 = $p75;
  }
  
  public function getP75()
  {
    return $this->p75;
  }
}


class_alias(Percentiles::class, 'Google_Service_ChromeUXReport_Percentiles');
