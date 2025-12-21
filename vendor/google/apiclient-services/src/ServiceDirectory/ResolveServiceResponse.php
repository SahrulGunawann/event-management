<?php


namespace Google\Service\ServiceDirectory;

class ResolveServiceResponse extends \Google\Model
{
  protected $serviceType = Service::class;
  protected $serviceDataType = '';

  
  public function setService(Service $service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(ResolveServiceResponse::class, 'Google_Service_ServiceDirectory_ResolveServiceResponse');
