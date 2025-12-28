<?php


namespace Google\Service\CloudIot;

class StateNotificationConfig extends \Google\Model
{
  
  public $pubsubTopicName;

  
  public function setPubsubTopicName($pubsubTopicName)
  {
    $this->pubsubTopicName = $pubsubTopicName;
  }
  
  public function getPubsubTopicName()
  {
    return $this->pubsubTopicName;
  }
}


class_alias(StateNotificationConfig::class, 'Google_Service_CloudIot_StateNotificationConfig');
