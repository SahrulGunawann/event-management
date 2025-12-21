<?php


namespace Google\Service\PubsubLite;

class ListTopicSubscriptionsResponse extends \Google\Collection
{
  protected $collection_key = 'subscriptions';
  
  public $nextPageToken;
  
  public $subscriptions;

  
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


class_alias(ListTopicSubscriptionsResponse::class, 'Google_Service_PubsubLite_ListTopicSubscriptionsResponse');
