<?php


namespace Google\Service\Walletobjects;

class ExpiryNotification extends \Google\Model
{
  
  public $enableNotification;

  
  public function setEnableNotification($enableNotification)
  {
    $this->enableNotification = $enableNotification;
  }
  
  public function getEnableNotification()
  {
    return $this->enableNotification;
  }
}


class_alias(ExpiryNotification::class, 'Google_Service_Walletobjects_ExpiryNotification');
