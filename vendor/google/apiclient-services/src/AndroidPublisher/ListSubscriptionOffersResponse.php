<?php


namespace Google\Service\AndroidPublisher;

class ListSubscriptionOffersResponse extends \Google\Collection
{
  protected $collection_key = 'subscriptionOffers';
  
  public $nextPageToken;
  protected $subscriptionOffersType = SubscriptionOffer::class;
  protected $subscriptionOffersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSubscriptionOffers($subscriptionOffers)
  {
    $this->subscriptionOffers = $subscriptionOffers;
  }
  
  public function getSubscriptionOffers()
  {
    return $this->subscriptionOffers;
  }
}


class_alias(ListSubscriptionOffersResponse::class, 'Google_Service_AndroidPublisher_ListSubscriptionOffersResponse');
