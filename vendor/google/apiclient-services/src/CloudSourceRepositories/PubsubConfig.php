<?php


namespace Google\Service\CloudSourceRepositories;

class PubsubConfig extends \Google\Model
{
  
  public $messageFormat;
  
  public $serviceAccountEmail;
  
  public $topic;

  
  public function setMessageFormat($messageFormat)
  {
    $this->messageFormat = $messageFormat;
  }
  
  public function getMessageFormat()
  {
    return $this->messageFormat;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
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


class_alias(PubsubConfig::class, 'Google_Service_CloudSourceRepositories_PubsubConfig');
