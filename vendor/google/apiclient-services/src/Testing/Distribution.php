<?php


namespace Google\Service\Testing;

class Distribution extends \Google\Model
{
  
  public $marketShare;
  
  public $measurementTime;

  public function setMarketShare($marketShare)
  {
    $this->marketShare = $marketShare;
  }
  public function getMarketShare()
  {
    return $this->marketShare;
  }
  
  public function setMeasurementTime($measurementTime)
  {
    $this->measurementTime = $measurementTime;
  }
  
  public function getMeasurementTime()
  {
    return $this->measurementTime;
  }
}


class_alias(Distribution::class, 'Google_Service_Testing_Distribution');
