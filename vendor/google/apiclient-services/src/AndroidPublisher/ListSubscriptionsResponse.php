<?php


namespace Google\Service\AndroidPublisher;

class ListSubscriptionsResponse extends \Google\Collection
{
  protected $collection_key = 'subscriptions';
  
  public $nextPageToken;
  protected $subscriptionsType = Subscription::class;
  protected $subscriptionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSubscriptions($subscriptions)
  {
    $this->subscriptions = $subscriptions;
  }
  
  public function getSubscriptions()
  {
    return $this->subscriptions;
  }
}


class_alias(ListSubscriptionsResponse::class, 'Google_Service_AndroidPublisher_ListSubscriptionsResponse');
