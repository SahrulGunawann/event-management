<?php


namespace Google\Service\CloudHealthcare;

class PubsubDestination extends \Google\Model
{
  
  public $pubsubTopic;

  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
}


class_alias(PubsubDestination::class, 'Google_Service_CloudHealthcare_PubsubDestination');
