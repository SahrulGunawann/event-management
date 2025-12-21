<?php


namespace Google\Service\Compute;

class InterconnectLocationRegionInfo extends \Google\Model
{
  
  public const LOCATION_PRESENCE_GLOBAL = 'GLOBAL';
  
  public const LOCATION_PRESENCE_LOCAL_REGION = 'LOCAL_REGION';
  
  public const LOCATION_PRESENCE_LP_GLOBAL = 'LP_GLOBAL';
  
  public const LOCATION_PRESENCE_LP_LOCAL_REGION = 'LP_LOCAL_REGION';
  
  public $expectedRttMs;
  
  public $l2ForwardingEnabled;
  
  public $locationPresence;
  
  public $region;

  
  public function setExpectedRttMs($expectedRttMs)
  {
    $this->expectedRttMs = $expectedRttMs;
  }
  
  public function getExpectedRttMs()
  {
    return $this->expectedRttMs;
  }
  
  public function setL2ForwardingEnabled($l2ForwardingEnabled)
  {
    $this->l2ForwardingEnabled = $l2ForwardingEnabled;
  }
  
  public function getL2ForwardingEnabled()
  {
    return $this->l2ForwardingEnabled;
  }
  
  public function setLocationPresence($locationPresence)
  {
    $this->locationPresence = $locationPresence;
  }
  
  public function getLocationPresence()
  {
    return $this->locationPresence;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(InterconnectLocationRegionInfo::class, 'Google_Service_Compute_InterconnectLocationRegionInfo');
