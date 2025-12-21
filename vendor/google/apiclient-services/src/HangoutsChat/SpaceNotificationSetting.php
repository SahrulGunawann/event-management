<?php


namespace Google\Service\HangoutsChat;

class SpaceNotificationSetting extends \Google\Model
{
  
  public const MUTE_SETTING_MUTE_SETTING_UNSPECIFIED = 'MUTE_SETTING_UNSPECIFIED';
  
  public const MUTE_SETTING_UNMUTED = 'UNMUTED';
  
  public const MUTE_SETTING_MUTED = 'MUTED';
  
  public const NOTIFICATION_SETTING_NOTIFICATION_SETTING_UNSPECIFIED = 'NOTIFICATION_SETTING_UNSPECIFIED';
  
  public const NOTIFICATION_SETTING_ALL = 'ALL';
  
  public const NOTIFICATION_SETTING_MAIN_CONVERSATIONS = 'MAIN_CONVERSATIONS';
  
  public const NOTIFICATION_SETTING_FOR_YOU = 'FOR_YOU';
  
  public const NOTIFICATION_SETTING_OFF = 'OFF';
  
  public $muteSetting;
  
  public $name;
  
  public $notificationSetting;

  
  public function setMuteSetting($muteSetting)
  {
    $this->muteSetting = $muteSetting;
  }
  
  public function getMuteSetting()
  {
    return $this->muteSetting;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationSetting($notificationSetting)
  {
    $this->notificationSetting = $notificationSetting;
  }
  
  public function getNotificationSetting()
  {
    return $this->notificationSetting;
  }
}


class_alias(SpaceNotificationSetting::class, 'Google_Service_HangoutsChat_SpaceNotificationSetting');
