<?php


namespace Google\Service\Fcmdata;

class GoogleFirebaseFcmDataV1beta1DeliveryPerformancePercents extends \Google\Model
{
  
  public $delayedDeviceDoze;
  
  public $delayedDeviceOffline;
  
  public $delayedMessageThrottled;
  
  public $delayedUserStopped;
  
  public $deliveredNoDelay;

  
  public function setDelayedDeviceDoze($delayedDeviceDoze)
  {
    $this->delayedDeviceDoze = $delayedDeviceDoze;
  }
  
  public function getDelayedDeviceDoze()
  {
    return $this->delayedDeviceDoze;
  }
  
  public function setDelayedDeviceOffline($delayedDeviceOffline)
  {
    $this->delayedDeviceOffline = $delayedDeviceOffline;
  }
  
  public function getDelayedDeviceOffline()
  {
    return $this->delayedDeviceOffline;
  }
  
  public function setDelayedMessageThrottled($delayedMessageThrottled)
  {
    $this->delayedMessageThrottled = $delayedMessageThrottled;
  }
  
  public function getDelayedMessageThrottled()
  {
    return $this->delayedMessageThrottled;
  }
  
  public function setDelayedUserStopped($delayedUserStopped)
  {
    $this->delayedUserStopped = $delayedUserStopped;
  }
  
  public function getDelayedUserStopped()
  {
    return $this->delayedUserStopped;
  }
  
  public function setDeliveredNoDelay($deliveredNoDelay)
  {
    $this->deliveredNoDelay = $deliveredNoDelay;
  }
  
  public function getDeliveredNoDelay()
  {
    return $this->deliveredNoDelay;
  }
}


class_alias(GoogleFirebaseFcmDataV1beta1DeliveryPerformancePercents::class, 'Google_Service_Fcmdata_GoogleFirebaseFcmDataV1beta1DeliveryPerformancePercents');
