<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1Duration extends \Google\Model
{
  
  public $count;
  
  public $unit;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1Duration::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1Duration');
