<?php


namespace Google\Service\DisplayVideo;

class AdGroup extends \Google\Model
{
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_UNSPECIFIED = 'AD_GROUP_FORMAT_UNSPECIFIED';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_IN_STREAM = 'AD_GROUP_FORMAT_IN_STREAM';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_VIDEO_DISCOVERY = 'AD_GROUP_FORMAT_VIDEO_DISCOVERY';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_BUMPER = 'AD_GROUP_FORMAT_BUMPER';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_NON_SKIPPABLE_IN_STREAM = 'AD_GROUP_FORMAT_NON_SKIPPABLE_IN_STREAM';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_AUDIO = 'AD_GROUP_FORMAT_AUDIO';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_RESPONSIVE = 'AD_GROUP_FORMAT_RESPONSIVE';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_REACH = 'AD_GROUP_FORMAT_REACH';
  
  public const AD_GROUP_FORMAT_AD_GROUP_FORMAT_MASTHEAD = 'AD_GROUP_FORMAT_MASTHEAD';
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public $adGroupFormat;
  
  public $adGroupId;
  
  public $advertiserId;
  protected $bidStrategyType = BiddingStrategy::class;
  protected $bidStrategyDataType = '';
  
  public $displayName;
  
  public $entityStatus;
  
  public $lineItemId;
  
  public $name;
  protected $productFeedDataType = ProductFeedData::class;
  protected $productFeedDataDataType = '';
  protected $targetingExpansionType = TargetingExpansionConfig::class;
  protected $targetingExpansionDataType = '';

  
  public function setAdGroupFormat($adGroupFormat)
  {
    $this->adGroupFormat = $adGroupFormat;
  }
  
  public function getAdGroupFormat()
  {
    return $this->adGroupFormat;
  }
  
  public function setAdGroupId($adGroupId)
  {
    $this->adGroupId = $adGroupId;
  }
  
  public function getAdGroupId()
  {
    return $this->adGroupId;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setBidStrategy(BiddingStrategy $bidStrategy)
  {
    $this->bidStrategy = $bidStrategy;
  }
  
  public function getBidStrategy()
  {
    return $this->bidStrategy;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
  
  public function setLineItemId($lineItemId)
  {
    $this->lineItemId = $lineItemId;
  }
  
  public function getLineItemId()
  {
    return $this->lineItemId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProductFeedData(ProductFeedData $productFeedData)
  {
    $this->productFeedData = $productFeedData;
  }
  
  public function getProductFeedData()
  {
    return $this->productFeedData;
  }
  
  public function setTargetingExpansion(TargetingExpansionConfig $targetingExpansion)
  {
    $this->targetingExpansion = $targetingExpansion;
  }
  
  public function getTargetingExpansion()
  {
    return $this->targetingExpansion;
  }
}


class_alias(AdGroup::class, 'Google_Service_DisplayVideo_AdGroup');
