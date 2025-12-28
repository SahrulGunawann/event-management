<?php


namespace Google\Service\Monitoring;

class Minutes extends \Google\Model
{
  
  public $periodicity;

  
  public function setPeriodicity($periodicity)
  {
    $this->periodicity = $periodicity;
  }
  
  public function getPeriodicity()
  {
    return $this->periodicity;
  }
}


class_alias(Minutes::class, 'Google_Service_Monitoring_Minutes');
