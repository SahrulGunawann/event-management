<?php


namespace Google\Service\Compute;

class SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfig extends \Google\Collection
{
  protected $collection_key = 'trafficGranularityConfigs';
  
  public $autoDeployConfidenceThreshold;
  
  public $autoDeployExpirationSec;
  
  public $autoDeployImpactedBaselineThreshold;
  
  public $autoDeployLoadThreshold;
  
  public $detectionAbsoluteQps;
  
  public $detectionLoadThreshold;
  
  public $detectionRelativeToBaselineQps;
  
  public $name;
  protected $trafficGranularityConfigsType = SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfigTrafficGranularityConfig::class;
  protected $trafficGranularityConfigsDataType = 'array';

  
  public function setAutoDeployConfidenceThreshold($autoDeployConfidenceThreshold)
  {
    $this->autoDeployConfidenceThreshold = $autoDeployConfidenceThreshold;
  }
  
  public function getAutoDeployConfidenceThreshold()
  {
    return $this->autoDeployConfidenceThreshold;
  }
  
  public function setAutoDeployExpirationSec($autoDeployExpirationSec)
  {
    $this->autoDeployExpirationSec = $autoDeployExpirationSec;
  }
  
  public function getAutoDeployExpirationSec()
  {
    return $this->autoDeployExpirationSec;
  }
  
  public function setAutoDeployImpactedBaselineThreshold($autoDeployImpactedBaselineThreshold)
  {
    $this->autoDeployImpactedBaselineThreshold = $autoDeployImpactedBaselineThreshold;
  }
  
  public function getAutoDeployImpactedBaselineThreshold()
  {
    return $this->autoDeployImpactedBaselineThreshold;
  }
  
  public function setAutoDeployLoadThreshold($autoDeployLoadThreshold)
  {
    $this->autoDeployLoadThreshold = $autoDeployLoadThreshold;
  }
  
  public function getAutoDeployLoadThreshold()
  {
    return $this->autoDeployLoadThreshold;
  }
  
  public function setDetectionAbsoluteQps($detectionAbsoluteQps)
  {
    $this->detectionAbsoluteQps = $detectionAbsoluteQps;
  }
  
  public function getDetectionAbsoluteQps()
  {
    return $this->detectionAbsoluteQps;
  }
  
  public function setDetectionLoadThreshold($detectionLoadThreshold)
  {
    $this->detectionLoadThreshold = $detectionLoadThreshold;
  }
  
  public function getDetectionLoadThreshold()
  {
    return $this->detectionLoadThreshold;
  }
  
  public function setDetectionRelativeToBaselineQps($detectionRelativeToBaselineQps)
  {
    $this->detectionRelativeToBaselineQps = $detectionRelativeToBaselineQps;
  }
  
  public function getDetectionRelativeToBaselineQps()
  {
    return $this->detectionRelativeToBaselineQps;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTrafficGranularityConfigs($trafficGranularityConfigs)
  {
    $this->trafficGranularityConfigs = $trafficGranularityConfigs;
  }
  
  public function getTrafficGranularityConfigs()
  {
    return $this->trafficGranularityConfigs;
  }
}


class_alias(SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfig::class, 'Google_Service_Compute_SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfig');
