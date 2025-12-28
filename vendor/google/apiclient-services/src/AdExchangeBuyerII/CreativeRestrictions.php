<?php


namespace Google\Service\AdExchangeBuyerII;

class CreativeRestrictions extends \Google\Collection
{
  
  public const CREATIVE_FORMAT_CREATIVE_FORMAT_UNSPECIFIED = 'CREATIVE_FORMAT_UNSPECIFIED';
  
  public const CREATIVE_FORMAT_DISPLAY = 'DISPLAY';
  
  public const CREATIVE_FORMAT_VIDEO = 'VIDEO';
  
  public const SKIPPABLE_AD_TYPE_SKIPPABLE_AD_TYPE_UNSPECIFIED = 'SKIPPABLE_AD_TYPE_UNSPECIFIED';
  
  public const SKIPPABLE_AD_TYPE_SKIPPABLE = 'SKIPPABLE';
  
  public const SKIPPABLE_AD_TYPE_INSTREAM_SELECT = 'INSTREAM_SELECT';
  
  public const SKIPPABLE_AD_TYPE_NOT_SKIPPABLE = 'NOT_SKIPPABLE';
  protected $collection_key = 'creativeSpecifications';
  
  public $creativeFormat;
  protected $creativeSpecificationsType = CreativeSpecification::class;
  protected $creativeSpecificationsDataType = 'array';
  
  public $skippableAdType;

  
  public function setCreativeFormat($creativeFormat)
  {
    $this->creativeFormat = $creativeFormat;
  }
  
  public function getCreativeFormat()
  {
    return $this->creativeFormat;
  }
  
  public function setCreativeSpecifications($creativeSpecifications)
  {
    $this->creativeSpecifications = $creativeSpecifications;
  }
  
  public function getCreativeSpecifications()
  {
    return $this->creativeSpecifications;
  }
  
  public function setSkippableAdType($skippableAdType)
  {
    $this->skippableAdType = $skippableAdType;
  }
  
  public function getSkippableAdType()
  {
    return $this->skippableAdType;
  }
}


class_alias(CreativeRestrictions::class, 'Google_Service_AdExchangeBuyerII_CreativeRestrictions');
