<?php


namespace Google\Service\Reseller;

class Subscriptions extends \Google\Collection
{
  protected $collection_key = 'subscriptions';
  
  public $kind;
  
  public $nextPageToken;
  protected $subscriptionsType = Subscription::class;
  protected $subscriptionsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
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


class_alias(Subscriptions::class, 'Google_Service_Reseller_Subscriptions');
