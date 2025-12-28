<?php


namespace Google\Service\DataFusion;

class EventPublishConfig extends \Google\Model
{
  
  public $enabled;
  
  public $topic;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(EventPublishConfig::class, 'Google_Service_DataFusion_EventPublishConfig');
