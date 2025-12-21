<?php


namespace Google\Service\Walletobjects;

class UpcomingNotification extends \Google\Model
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


class_alias(UpcomingNotification::class, 'Google_Service_Walletobjects_UpcomingNotification');
