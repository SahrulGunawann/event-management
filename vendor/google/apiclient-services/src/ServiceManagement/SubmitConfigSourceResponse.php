<?php


namespace Google\Service\ServiceManagement;

class SubmitConfigSourceResponse extends \Google\Model
{
  protected $serviceConfigType = Service::class;
  protected $serviceConfigDataType = '';

  
  public function setServiceConfig(Service $serviceConfig)
  {
    $this->serviceConfig = $serviceConfig;
  }
  
  public function getServiceConfig()
  {
    return $this->serviceConfig;
  }
}


class_alias(SubmitConfigSourceResponse::class, 'Google_Service_ServiceManagement_SubmitConfigSourceResponse');
