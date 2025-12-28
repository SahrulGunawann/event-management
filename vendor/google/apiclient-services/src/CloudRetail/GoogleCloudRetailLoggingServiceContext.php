<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailLoggingServiceContext extends \Google\Model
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


class_alias(GoogleCloudRetailLoggingServiceContext::class, 'Google_Service_CloudRetail_GoogleCloudRetailLoggingServiceContext');
