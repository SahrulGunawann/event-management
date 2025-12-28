<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1TrafficShapingConfig extends \Google\Model
{
  
  public $duration;
  
  public $quotaLimit;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setQuotaLimit($quotaLimit)
  {
    $this->quotaLimit = $quotaLimit;
  }
  
  public function getQuotaLimit()
  {
    return $this->quotaLimit;
  }
}


class_alias(GoogleCloudConnectorsV1TrafficShapingConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1TrafficShapingConfig');
