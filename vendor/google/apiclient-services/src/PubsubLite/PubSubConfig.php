<?php


namespace Google\Service\PubsubLite;

class PubSubConfig extends \Google\Model
{
  
  public $topic;

  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(PubSubConfig::class, 'Google_Service_PubsubLite_PubSubConfig');
