<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionPurchasesDeferResponse extends \Google\Model
{
  
  public $newExpiryTimeMillis;

  
  public function setNewExpiryTimeMillis($newExpiryTimeMillis)
  {
    $this->newExpiryTimeMillis = $newExpiryTimeMillis;
  }
  
  public function getNewExpiryTimeMillis()
  {
    return $this->newExpiryTimeMillis;
  }
}


class_alias(SubscriptionPurchasesDeferResponse::class, 'Google_Service_AndroidPublisher_SubscriptionPurchasesDeferResponse');
