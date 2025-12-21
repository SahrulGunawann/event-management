<?php


namespace Google\Service\ServiceUsage;

class Impact extends \Google\Model
{
  
  public const IMPACT_TYPE_IMPACT_TYPE_UNSPECIFIED = 'IMPACT_TYPE_UNSPECIFIED';
  
  public const IMPACT_TYPE_DEPENDENCY_MISSING_DEPENDENCIES = 'DEPENDENCY_MISSING_DEPENDENCIES';
  
  public const IMPACT_TYPE_RESOURCE_EXISTENCE_PROJECT = 'RESOURCE_EXISTENCE_PROJECT';
  
  public $detail;
  
  public $impactType;
  
  public $parent;

  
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
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(Impact::class, 'Google_Service_ServiceUsage_Impact');
