<?php


namespace Google\Service\Chromewebstore;

class ItemRevisionStatus extends \Google\Collection
{
  
  public const STATE_ITEM_STATE_UNSPECIFIED = 'ITEM_STATE_UNSPECIFIED';
  
  public const STATE_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const STATE_STAGED = 'STAGED';
  
  public const STATE_PUBLISHED = 'PUBLISHED';
  
  public const STATE_PUBLISHED_TO_TESTERS = 'PUBLISHED_TO_TESTERS';
  
  public const STATE_REJECTED = 'REJECTED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $collection_key = 'distributionChannels';
  protected $distributionChannelsType = DistributionChannel::class;
  protected $distributionChannelsDataType = 'array';
  
  public $state;

  
  public function setDistributionChannels($distributionChannels)
  {
    $this->distributionChannels = $distributionChannels;
  }
  
  public function getDistributionChannels()
  {
    return $this->distributionChannels;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ItemRevisionStatus::class, 'Google_Service_Chromewebstore_ItemRevisionStatus');
