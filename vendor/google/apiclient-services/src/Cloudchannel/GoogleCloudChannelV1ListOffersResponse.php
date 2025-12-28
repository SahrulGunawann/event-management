<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListOffersResponse extends \Google\Collection
{
  protected $collection_key = 'offers';
  
  public $nextPageToken;
  protected $offersType = GoogleCloudChannelV1Offer::class;
  protected $offersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOffers($offers)
  {
    $this->offers = $offers;
  }
  
  public function getOffers()
  {
    return $this->offers;
  }
}


class_alias(GoogleCloudChannelV1ListOffersResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListOffersResponse');
