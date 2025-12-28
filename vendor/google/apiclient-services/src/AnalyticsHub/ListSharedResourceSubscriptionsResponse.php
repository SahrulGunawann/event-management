<?php


namespace Google\Service\AnalyticsHub;

class ListSharedResourceSubscriptionsResponse extends \Google\Collection
{
  protected $collection_key = 'sharedResourceSubscriptions';
  
  public $nextPageToken;
  protected $sharedResourceSubscriptionsType = Subscription::class;
  protected $sharedResourceSubscriptionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSharedResourceSubscriptions($sharedResourceSubscriptions)
  {
    $this->sharedResourceSubscriptions = $sharedResourceSubscriptions;
  }
  
  public function getSharedResourceSubscriptions()
  {
    return $this->sharedResourceSubscriptions;
  }
}


class_alias(ListSharedResourceSubscriptionsResponse::class, 'Google_Service_AnalyticsHub_ListSharedResourceSubscriptionsResponse');
