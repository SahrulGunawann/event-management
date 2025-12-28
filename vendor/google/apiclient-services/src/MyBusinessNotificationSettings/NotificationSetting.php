<?php


namespace Google\Service\MyBusinessNotificationSettings;

class NotificationSetting extends \Google\Collection
{
  protected $collection_key = 'notificationTypes';
  
  public $name;
  
  public $notificationTypes;
  
  public $pubsubTopic;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationTypes($notificationTypes)
  {
    $this->notificationTypes = $notificationTypes;
  }
  
  public function getNotificationTypes()
  {
    return $this->notificationTypes;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
}


class_alias(NotificationSetting::class, 'Google_Service_MyBusinessNotificationSettings_NotificationSetting');
