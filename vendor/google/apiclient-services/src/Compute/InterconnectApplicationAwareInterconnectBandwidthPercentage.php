<?php


namespace Google\Service\Compute;

class InterconnectApplicationAwareInterconnectBandwidthPercentage extends \Google\Model
{
  
  public const TRAFFIC_CLASS_TC1 = 'TC1';
  
  public const TRAFFIC_CLASS_TC2 = 'TC2';
  
  public const TRAFFIC_CLASS_TC3 = 'TC3';
  
  public const TRAFFIC_CLASS_TC4 = 'TC4';
  
  public const TRAFFIC_CLASS_TC5 = 'TC5';
  
  public const TRAFFIC_CLASS_TC6 = 'TC6';
  
  public $percentage;
  
  public $trafficClass;

  
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
  
  public function setTrafficClass($trafficClass)
  {
    $this->trafficClass = $trafficClass;
  }
  
  public function getTrafficClass()
  {
    return $this->trafficClass;
  }
}


class_alias(InterconnectApplicationAwareInterconnectBandwidthPercentage::class, 'Google_Service_Compute_InterconnectApplicationAwareInterconnectBandwidthPercentage');
