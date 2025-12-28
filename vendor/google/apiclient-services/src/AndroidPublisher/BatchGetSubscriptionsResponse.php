<?php


namespace Google\Service\AndroidPublisher;

class BatchGetSubscriptionsResponse extends \Google\Collection
{
  protected $collection_key = 'subscriptions';
  protected $subscriptionsType = Subscription::class;
  protected $subscriptionsDataType = 'array';

  
  public function setSubscriptions($subscriptions)
  {
    $this->subscriptions = $subscriptions;
  }
  
  public function getSubscriptions()
  {
    return $this->subscriptions;
  }
}


class_alias(BatchGetSubscriptionsResponse::class, 'Google_Service_AndroidPublisher_BatchGetSubscriptionsResponse');
