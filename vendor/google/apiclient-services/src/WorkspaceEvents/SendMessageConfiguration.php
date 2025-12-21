<?php


namespace Google\Service\WorkspaceEvents;

class SendMessageConfiguration extends \Google\Collection
{
  protected $collection_key = 'acceptedOutputModes';
  
  public $acceptedOutputModes;
  
  public $blocking;
  
  public $historyLength;
  protected $pushNotificationType = PushNotificationConfig::class;
  protected $pushNotificationDataType = '';

  
  public function setAcceptedOutputModes($acceptedOutputModes)
  {
    $this->acceptedOutputModes = $acceptedOutputModes;
  }
  
  public function getAcceptedOutputModes()
  {
    return $this->acceptedOutputModes;
  }
  
  public function setBlocking($blocking)
  {
    $this->blocking = $blocking;
  }
  
  public function getBlocking()
  {
    return $this->blocking;
  }
  
  public function setHistoryLength($historyLength)
  {
    $this->historyLength = $historyLength;
  }
  
  public function getHistoryLength()
  {
    return $this->historyLength;
  }
  
  public function setPushNotification(PushNotificationConfig $pushNotification)
  {
    $this->pushNotification = $pushNotification;
  }
  
  public function getPushNotification()
  {
    return $this->pushNotification;
  }
}


class_alias(SendMessageConfiguration::class, 'Google_Service_WorkspaceEvents_SendMessageConfiguration');
