<?php


namespace Google\Service\SubscriptionLinking;

class Entitlement extends \Google\Model
{
  
  public $detail;
  
  public $expireTime;
  
  public $productId;
  
  public $subscriptionToken;

  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setSubscriptionToken($subscriptionToken)
  {
    $this->subscriptionToken = $subscriptionToken;
  }
  
  public function getSubscriptionToken()
  {
    return $this->subscriptionToken;
  }
}


class_alias(Entitlement::class, 'Google_Service_SubscriptionLinking_Entitlement');
