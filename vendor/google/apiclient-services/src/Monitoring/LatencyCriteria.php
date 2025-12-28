<?php


namespace Google\Service\Monitoring;

class LatencyCriteria extends \Google\Model
{
  
  public $threshold;

  
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  
  public function getThreshold()
  {
    return $this->threshold;
  }
}


class_alias(LatencyCriteria::class, 'Google_Service_Monitoring_LatencyCriteria');
