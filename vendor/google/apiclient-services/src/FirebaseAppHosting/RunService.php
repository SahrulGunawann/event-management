<?php


namespace Google\Service\FirebaseAppHosting;

class RunService extends \Google\Model
{
  
  public $service;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(RunService::class, 'Google_Service_FirebaseAppHosting_RunService');
