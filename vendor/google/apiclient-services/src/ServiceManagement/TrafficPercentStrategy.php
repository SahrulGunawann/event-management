<?php


namespace Google\Service\ServiceManagement;

class TrafficPercentStrategy extends \Google\Model
{
  
  public $percentages;

  public function setPercentages($percentages)
  {
    $this->percentages = $percentages;
  }
  public function getPercentages()
  {
    return $this->percentages;
  }
}


class_alias(TrafficPercentStrategy::class, 'Google_Service_ServiceManagement_TrafficPercentStrategy');
