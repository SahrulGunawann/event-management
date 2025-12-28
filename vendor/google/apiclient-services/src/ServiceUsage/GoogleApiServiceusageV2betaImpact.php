<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV2betaImpact extends \Google\Model
{
  
  public const IMPACT_TYPE_IMPACT_TYPE_UNSPECIFIED = 'IMPACT_TYPE_UNSPECIFIED';
  
  public const IMPACT_TYPE_DEPENDENCY_MISSING_DEPENDENCIES = 'DEPENDENCY_MISSING_DEPENDENCIES';
  
  public $detail;
  
  public $impactType;
  
  public $missingDependency;

  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setImpactType($impactType)
  {
    $this->impactType = $impactType;
  }
  
  public function getImpactType()
  {
    return $this->impactType;
  }
  
  public function setMissingDependency($missingDependency)
  {
    $this->missingDependency = $missingDependency;
  }
  
  public function getMissingDependency()
  {
    return $this->missingDependency;
  }
}


class_alias(GoogleApiServiceusageV2betaImpact::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV2betaImpact');
