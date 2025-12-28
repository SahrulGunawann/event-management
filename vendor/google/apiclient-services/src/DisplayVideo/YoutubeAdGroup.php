<?php


namespace Google\Service\DisplayVideo;

class YoutubeAdGroup extends \Google\Collection
{
  protected $collection_key = 'youtubeAdIds';
  
  public $adGroupFormat;
  
  public $adGroupId;
  
  public $advertiserId;
  protected $biddingStrategyType = YoutubeAndPartnersBiddingStrategy::class;
  protected $biddingStrategyDataType = '';
  
  public $displayName;
  
  public $entityStatus;
  
  public $lineItemId;
  
  public $name;
  protected $productFeedDataType = ProductFeedData::class;
  protected $productFeedDataDataType = '';
  protected $targetingExpansionType = TargetingExpansionConfig::class;
  protected $targetingExpansionDataType = '';
  
  public $youtubeAdIds;

  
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
  
  public function setBiddingStrategy(YoutubeAndPartnersBiddingStrategy $biddingStrategy)
  {
    $this->biddingStrategy = $biddingStrategy;
  }
  
  public function getBiddingStrategy()
  {
    return $this->biddingStrategy;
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
  
  public function setYoutubeAdIds($youtubeAdIds)
  {
    $this->youtubeAdIds = $youtubeAdIds;
  }
  
  public function getYoutubeAdIds()
  {
    return $this->youtubeAdIds;
  }
}


class_alias(YoutubeAdGroup::class, 'Google_Service_DisplayVideo_YoutubeAdGroup');
