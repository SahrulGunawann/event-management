<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListPurchasableOffersResponse extends \Google\Collection
{
  protected $collection_key = 'purchasableOffers';
  
  public $nextPageToken;
  protected $purchasableOffersType = GoogleCloudChannelV1PurchasableOffer::class;
  protected $purchasableOffersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPurchasableOffers($purchasableOffers)
  {
    $this->purchasableOffers = $purchasableOffers;
  }
  
  public function getPurchasableOffers()
  {
    return $this->purchasableOffers;
  }
}


class_alias(GoogleCloudChannelV1ListPurchasableOffersResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListPurchasableOffersResponse');
