<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineLoggingServiceContext extends \Google\Model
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


class_alias(GoogleCloudDiscoveryengineLoggingServiceContext::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineLoggingServiceContext');
