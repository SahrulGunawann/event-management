<?php


namespace Google\Service\DeveloperConnect;

class ServiceDirectoryConfig extends \Google\Model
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


class_alias(ServiceDirectoryConfig::class, 'Google_Service_DeveloperConnect_ServiceDirectoryConfig');
