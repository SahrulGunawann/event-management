<?php


namespace Google\Service\CloudIot;

class EventNotificationConfig extends \Google\Model
{
  
  public $pubsubTopicName;
  
  public $subfolderMatches;

  
  public function setPubsubTopicName($pubsubTopicName)
  {
    $this->pubsubTopicName = $pubsubTopicName;
  }
  
  public function getPubsubTopicName()
  {
    return $this->pubsubTopicName;
  }
  
  public function setSubfolderMatches($subfolderMatches)
  {
    $this->subfolderMatches = $subfolderMatches;
  }
  
  public function getSubfolderMatches()
  {
    return $this->subfolderMatches;
  }
}


class_alias(EventNotificationConfig::class, 'Google_Service_CloudIot_EventNotificationConfig');
