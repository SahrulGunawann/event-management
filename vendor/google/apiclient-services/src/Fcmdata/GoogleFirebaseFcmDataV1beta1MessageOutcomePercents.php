<?php


namespace Google\Service\Fcmdata;

class GoogleFirebaseFcmDataV1beta1MessageOutcomePercents extends \Google\Model
{
  
  public $collapsed;
  
  public $delivered;
  
  public $droppedAppForceStopped;
  
  public $droppedDeviceInactive;
  
  public $droppedTooManyPendingMessages;
  
  public $droppedTtlExpired;
  
  public $pending;

  
  public function setCollapsed($collapsed)
  {
    $this->collapsed = $collapsed;
  }
  
  public function getCollapsed()
  {
    return $this->collapsed;
  }
  
  public function setDelivered($delivered)
  {
    $this->delivered = $delivered;
  }
  
  public function getDelivered()
  {
    return $this->delivered;
  }
  
  public function setDroppedAppForceStopped($droppedAppForceStopped)
  {
    $this->droppedAppForceStopped = $droppedAppForceStopped;
  }
  
  public function getDroppedAppForceStopped()
  {
    return $this->droppedAppForceStopped;
  }
  
  public function setDroppedDeviceInactive($droppedDeviceInactive)
  {
    $this->droppedDeviceInactive = $droppedDeviceInactive;
  }
  
  public function getDroppedDeviceInactive()
  {
    return $this->droppedDeviceInactive;
  }
  
  public function setDroppedTooManyPendingMessages($droppedTooManyPendingMessages)
  {
    $this->droppedTooManyPendingMessages = $droppedTooManyPendingMessages;
  }
  
  public function getDroppedTooManyPendingMessages()
  {
    return $this->droppedTooManyPendingMessages;
  }
  
  public function setDroppedTtlExpired($droppedTtlExpired)
  {
    $this->droppedTtlExpired = $droppedTtlExpired;
  }
  
  public function getDroppedTtlExpired()
  {
    return $this->droppedTtlExpired;
  }
  
  public function setPending($pending)
  {
    $this->pending = $pending;
  }
  
  public function getPending()
  {
    return $this->pending;
  }
}


class_alias(GoogleFirebaseFcmDataV1beta1MessageOutcomePercents::class, 'Google_Service_Fcmdata_GoogleFirebaseFcmDataV1beta1MessageOutcomePercents');
