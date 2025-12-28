<?php


namespace Google\Service\PaymentsResellerSubscription;

class CreateSubscriptionIntent extends \Google\Model
{
  protected $cycleOptionsType = CycleOptions::class;
  protected $cycleOptionsDataType = '';
  
  public $parent;
  protected $subscriptionType = Subscription::class;
  protected $subscriptionDataType = '';
  
  public $subscriptionId;

  
  public function setCycleOptions(CycleOptions $cycleOptions)
  {
    $this->cycleOptions = $cycleOptions;
  }
  
  public function getCycleOptions()
  {
    return $this->cycleOptions;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setSubscription(Subscription $subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
  
  public function setSubscriptionId($subscriptionId)
  {
    $this->subscriptionId = $subscriptionId;
  }
  
  public function getSubscriptionId()
  {
    return $this->subscriptionId;
  }
}


class_alias(CreateSubscriptionIntent::class, 'Google_Service_PaymentsResellerSubscription_CreateSubscriptionIntent');
