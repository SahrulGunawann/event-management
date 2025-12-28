<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityProfileEnvironment extends \Google\Model
{
  
  public $attachTime;
  
  public $environment;

  
  public function setAttachTime($attachTime)
  {
    $this->attachTime = $attachTime;
  }
  
  public function getAttachTime()
  {
    return $this->attachTime;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
}


class_alias(GoogleCloudApigeeV1SecurityProfileEnvironment::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityProfileEnvironment');
