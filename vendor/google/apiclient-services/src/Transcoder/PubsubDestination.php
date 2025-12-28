<?php


namespace Google\Service\Transcoder;

class PubsubDestination extends \Google\Model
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


class_alias(PubsubDestination::class, 'Google_Service_Transcoder_PubsubDestination');
