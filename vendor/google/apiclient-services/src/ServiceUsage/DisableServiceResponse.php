<?php


namespace Google\Service\ServiceUsage;

class DisableServiceResponse extends \Google\Model
{
  protected $serviceType = GoogleApiServiceusageV1Service::class;
  protected $serviceDataType = '';

  
  public function setService(GoogleApiServiceusageV1Service $service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(DisableServiceResponse::class, 'Google_Service_ServiceUsage_DisableServiceResponse');
