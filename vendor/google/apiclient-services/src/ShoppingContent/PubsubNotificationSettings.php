<?php


namespace Google\Service\ShoppingContent;

class PubsubNotificationSettings extends \Google\Collection
{
  protected $collection_key = 'registeredEvents';
  
  public $cloudTopicName;
  
  public $kind;
  
  public $registeredEvents;

  
  public function setCloudTopicName($cloudTopicName)
  {
    $this->cloudTopicName = $cloudTopicName;
  }
  
  public function getCloudTopicName()
  {
    return $this->cloudTopicName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRegisteredEvents($registeredEvents)
  {
    $this->registeredEvents = $registeredEvents;
  }
  
  public function getRegisteredEvents()
  {
    return $this->registeredEvents;
  }
}


class_alias(PubsubNotificationSettings::class, 'Google_Service_ShoppingContent_PubsubNotificationSettings');
