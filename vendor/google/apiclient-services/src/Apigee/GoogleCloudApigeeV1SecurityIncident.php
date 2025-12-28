<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityIncident extends \Google\Collection
{
  
  public const OBSERVABILITY_OBSERVABILITY_UNSPECIFIED = 'OBSERVABILITY_UNSPECIFIED';
  
  public const OBSERVABILITY_ACTIVE = 'ACTIVE';
  
  public const OBSERVABILITY_ARCHIVED = 'ARCHIVED';
  
  public const RISK_LEVEL_RISK_LEVEL_UNSPECIFIED = 'RISK_LEVEL_UNSPECIFIED';
  
  public const RISK_LEVEL_LOW = 'LOW';
  
  public const RISK_LEVEL_MODERATE = 'MODERATE';
  
  public const RISK_LEVEL_SEVERE = 'SEVERE';
  protected $collection_key = 'detectionTypes';
  
  public $detectionTypes;
  
  public $displayName;
  
  public $firstDetectedTime;
  
  public $lastDetectedTime;
  
  public $lastObservabilityChangeTime;
  
  public $name;
  
  public $observability;
  
  public $riskLevel;
  
  public $trafficCount;

  
  public function setDetectionTypes($detectionTypes)
  {
    $this->detectionTypes = $detectionTypes;
  }
  
  public function getDetectionTypes()
  {
    return $this->detectionTypes;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFirstDetectedTime($firstDetectedTime)
  {
    $this->firstDetectedTime = $firstDetectedTime;
  }
  
  public function getFirstDetectedTime()
  {
    return $this->firstDetectedTime;
  }
  
  public function setLastDetectedTime($lastDetectedTime)
  {
    $this->lastDetectedTime = $lastDetectedTime;
  }
  
  public function getLastDetectedTime()
  {
    return $this->lastDetectedTime;
  }
  
  public function setLastObservabilityChangeTime($lastObservabilityChangeTime)
  {
    $this->lastObservabilityChangeTime = $lastObservabilityChangeTime;
  }
  
  public function getLastObservabilityChangeTime()
  {
    return $this->lastObservabilityChangeTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObservability($observability)
  {
    $this->observability = $observability;
  }
  
  public function getObservability()
  {
    return $this->observability;
  }
  
  public function setRiskLevel($riskLevel)
  {
    $this->riskLevel = $riskLevel;
  }
  
  public function getRiskLevel()
  {
    return $this->riskLevel;
  }
  
  public function setTrafficCount($trafficCount)
  {
    $this->trafficCount = $trafficCount;
  }
  
  public function getTrafficCount()
  {
    return $this->trafficCount;
  }
}


class_alias(GoogleCloudApigeeV1SecurityIncident::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityIncident');
