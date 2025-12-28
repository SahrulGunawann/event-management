<?php


namespace Google\Service\YouTube;

class SubscriptionContentDetails extends \Google\Model
{
  public const ACTIVITY_TYPE_subscriptionActivityTypeUnspecified = 'subscriptionActivityTypeUnspecified';
  public const ACTIVITY_TYPE_all = 'all';
  public const ACTIVITY_TYPE_uploads = 'uploads';
  
  public $activityType;
  
  public $newItemCount;
  
  public $totalItemCount;

  
  public function setActivityType($activityType)
  {
    $this->activityType = $activityType;
  }
  
  public function getActivityType()
  {
    return $this->activityType;
  }
  
  public function setNewItemCount($newItemCount)
  {
    $this->newItemCount = $newItemCount;
  }
  
  public function getNewItemCount()
  {
    return $this->newItemCount;
  }
  
  public function setTotalItemCount($totalItemCount)
  {
    $this->totalItemCount = $totalItemCount;
  }
  
  public function getTotalItemCount()
  {
    return $this->totalItemCount;
  }
}


class_alias(SubscriptionContentDetails::class, 'Google_Service_YouTube_SubscriptionContentDetails');
