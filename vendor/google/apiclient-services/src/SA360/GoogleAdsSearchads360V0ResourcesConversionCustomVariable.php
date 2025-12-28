<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesConversionCustomVariable extends \Google\Collection
{
  
  public const CARDINALITY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CARDINALITY_UNKNOWN = 'UNKNOWN';
  
  public const CARDINALITY_BELOW_ALL_LIMITS = 'BELOW_ALL_LIMITS';
  
  public const CARDINALITY_EXCEEDS_SEGMENTATION_LIMIT_BUT_NOT_STATS_LIMIT = 'EXCEEDS_SEGMENTATION_LIMIT_BUT_NOT_STATS_LIMIT';
  
  public const CARDINALITY_APPROACHES_STATS_LIMIT = 'APPROACHES_STATS_LIMIT';
  
  public const CARDINALITY_EXCEEDS_STATS_LIMIT = 'EXCEEDS_STATS_LIMIT';
  
  public const FAMILY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const FAMILY_UNKNOWN = 'UNKNOWN';
  
  public const FAMILY_STANDARD = 'STANDARD';
  
  public const FAMILY_FLOODLIGHT = 'FLOODLIGHT';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ACTIVATION_NEEDED = 'ACTIVATION_NEEDED';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_PAUSED = 'PAUSED';
  protected $collection_key = 'customColumnIds';
  
  public $cardinality;
  
  public $customColumnIds;
  
  public $family;
  protected $floodlightConversionCustomVariableInfoType = GoogleAdsSearchads360V0ResourcesConversionCustomVariableFloodlightConversionCustomVariableInfo::class;
  protected $floodlightConversionCustomVariableInfoDataType = '';
  
  public $id;
  
  public $name;
  
  public $ownerCustomer;
  
  public $resourceName;
  
  public $status;
  
  public $tag;

  
  public function setCardinality($cardinality)
  {
    $this->cardinality = $cardinality;
  }
  
  public function getCardinality()
  {
    return $this->cardinality;
  }
  
  public function setCustomColumnIds($customColumnIds)
  {
    $this->customColumnIds = $customColumnIds;
  }
  
  public function getCustomColumnIds()
  {
    return $this->customColumnIds;
  }
  
  public function setFamily($family)
  {
    $this->family = $family;
  }
  
  public function getFamily()
  {
    return $this->family;
  }
  
  public function setFloodlightConversionCustomVariableInfo(GoogleAdsSearchads360V0ResourcesConversionCustomVariableFloodlightConversionCustomVariableInfo $floodlightConversionCustomVariableInfo)
  {
    $this->floodlightConversionCustomVariableInfo = $floodlightConversionCustomVariableInfo;
  }
  
  public function getFloodlightConversionCustomVariableInfo()
  {
    return $this->floodlightConversionCustomVariableInfo;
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
  
  public function setOwnerCustomer($ownerCustomer)
  {
    $this->ownerCustomer = $ownerCustomer;
  }
  
  public function getOwnerCustomer()
  {
    return $this->ownerCustomer;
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
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesConversionCustomVariable::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesConversionCustomVariable');
