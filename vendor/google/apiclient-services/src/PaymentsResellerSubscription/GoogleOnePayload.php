<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleOnePayload extends \Google\Collection
{
  
  public const OFFERING_OFFERING_UNSPECIFIED = 'OFFERING_UNSPECIFIED';
  
  public const OFFERING_OFFERING_VAS_BUNDLE = 'OFFERING_VAS_BUNDLE';
  
  public const OFFERING_OFFERING_VAS_STANDALONE = 'OFFERING_VAS_STANDALONE';
  
  public const OFFERING_OFFERING_HARD_BUNDLE = 'OFFERING_HARD_BUNDLE';
  
  public const OFFERING_OFFERING_SOFT_BUNDLE = 'OFFERING_SOFT_BUNDLE';
  
  public const SALES_CHANNEL_CHANNEL_UNSPECIFIED = 'CHANNEL_UNSPECIFIED';
  
  public const SALES_CHANNEL_CHANNEL_RETAIL = 'CHANNEL_RETAIL';
  
  public const SALES_CHANNEL_CHANNEL_ONLINE_WEB = 'CHANNEL_ONLINE_WEB';
  
  public const SALES_CHANNEL_CHANNEL_ONLINE_ANDROID_APP = 'CHANNEL_ONLINE_ANDROID_APP';
  
  public const SALES_CHANNEL_CHANNEL_ONLINE_IOS_APP = 'CHANNEL_ONLINE_IOS_APP';
  protected $collection_key = 'campaigns';
  
  public $campaigns;
  
  public $offering;
  
  public $salesChannel;
  
  public $storeId;

  
  public function setCampaigns($campaigns)
  {
    $this->campaigns = $campaigns;
  }
  
  public function getCampaigns()
  {
    return $this->campaigns;
  }
  
  public function setOffering($offering)
  {
    $this->offering = $offering;
  }
  
  public function getOffering()
  {
    return $this->offering;
  }
  
  public function setSalesChannel($salesChannel)
  {
    $this->salesChannel = $salesChannel;
  }
  
  public function getSalesChannel()
  {
    return $this->salesChannel;
  }
  
  public function setStoreId($storeId)
  {
    $this->storeId = $storeId;
  }
  
  public function getStoreId()
  {
    return $this->storeId;
  }
}


class_alias(GoogleOnePayload::class, 'Google_Service_PaymentsResellerSubscription_GoogleOnePayload');
