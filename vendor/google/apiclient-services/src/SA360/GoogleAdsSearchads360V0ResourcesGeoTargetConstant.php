<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesGeoTargetConstant extends \Google\Model
{
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVAL_PLANNED = 'REMOVAL_PLANNED';
  
  public $canonicalName;
  
  public $countryCode;
  
  public $id;
  
  public $name;
  
  public $parentGeoTarget;
  
  public $resourceName;
  
  public $status;
  
  public $targetType;

  
  public function setCanonicalName($canonicalName)
  {
    $this->canonicalName = $canonicalName;
  }
  
  public function getCanonicalName()
  {
    return $this->canonicalName;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentGeoTarget($parentGeoTarget)
  {
    $this->parentGeoTarget = $parentGeoTarget;
  }
  
  public function getParentGeoTarget()
  {
    return $this->parentGeoTarget;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetType($targetType)
  {
    $this->targetType = $targetType;
  }
  
  public function getTargetType()
  {
    return $this->targetType;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesGeoTargetConstant::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesGeoTargetConstant');
