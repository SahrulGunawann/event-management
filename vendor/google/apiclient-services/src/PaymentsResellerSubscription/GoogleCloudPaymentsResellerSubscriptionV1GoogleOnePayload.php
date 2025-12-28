<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1GoogleOnePayload extends \Google\Collection
{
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


class_alias(GoogleCloudPaymentsResellerSubscriptionV1GoogleOnePayload::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1GoogleOnePayload');
