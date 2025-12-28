<?php


namespace Google\Service\WorkspaceEvents;

class TaskPushNotificationConfig extends \Google\Model
{
  
  public $name;
  protected $pushNotificationConfigType = PushNotificationConfig::class;
  protected $pushNotificationConfigDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPushNotificationConfig(PushNotificationConfig $pushNotificationConfig)
  {
    $this->pushNotificationConfig = $pushNotificationConfig;
  }
  
  public function getPushNotificationConfig()
  {
    return $this->pushNotificationConfig;
  }
}


class_alias(TaskPushNotificationConfig::class, 'Google_Service_WorkspaceEvents_TaskPushNotificationConfig');
