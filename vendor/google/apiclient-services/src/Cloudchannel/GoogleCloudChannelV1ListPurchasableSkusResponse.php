<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListPurchasableSkusResponse extends \Google\Collection
{
  protected $collection_key = 'purchasableSkus';
  
  public $nextPageToken;
  protected $purchasableSkusType = GoogleCloudChannelV1PurchasableSku::class;
  protected $purchasableSkusDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPurchasableSkus($purchasableSkus)
  {
    $this->purchasableSkus = $purchasableSkus;
  }
  
  public function getPurchasableSkus()
  {
    return $this->purchasableSkus;
  }
}


class_alias(GoogleCloudChannelV1ListPurchasableSkusResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListPurchasableSkusResponse');
