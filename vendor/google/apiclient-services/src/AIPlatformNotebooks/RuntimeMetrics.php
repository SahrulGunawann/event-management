<?php


namespace Google\Service\AIPlatformNotebooks;

class RuntimeMetrics extends \Google\Model
{
  
  public $systemMetrics = [];

  
  public function setSystemMetrics($systemMetrics)
  {
    $this->systemMetrics = $systemMetrics;
  }
  
  public function getSystemMetrics()
  {
    return $this->systemMetrics;
  }
}


class_alias(RuntimeMetrics::class, 'Google_Service_AIPlatformNotebooks_RuntimeMetrics');
