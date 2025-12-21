<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListTransferableOffersResponse extends \Google\Collection
{
  protected $collection_key = 'transferableOffers';
  
  public $nextPageToken;
  protected $transferableOffersType = GoogleCloudChannelV1TransferableOffer::class;
  protected $transferableOffersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransferableOffers($transferableOffers)
  {
    $this->transferableOffers = $transferableOffers;
  }
  
  public function getTransferableOffers()
  {
    return $this->transferableOffers;
  }
}


class_alias(GoogleCloudChannelV1ListTransferableOffersResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListTransferableOffersResponse');
