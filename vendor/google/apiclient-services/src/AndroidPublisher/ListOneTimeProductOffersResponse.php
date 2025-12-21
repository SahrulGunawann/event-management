<?php


namespace Google\Service\AndroidPublisher;

class ListOneTimeProductOffersResponse extends \Google\Collection
{
  protected $collection_key = 'oneTimeProductOffers';
  
  public $nextPageToken;
  protected $oneTimeProductOffersType = OneTimeProductOffer::class;
  protected $oneTimeProductOffersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOneTimeProductOffers($oneTimeProductOffers)
  {
    $this->oneTimeProductOffers = $oneTimeProductOffers;
  }
  
  public function getOneTimeProductOffers()
  {
    return $this->oneTimeProductOffers;
  }
}


class_alias(ListOneTimeProductOffersResponse::class, 'Google_Service_AndroidPublisher_ListOneTimeProductOffersResponse');
