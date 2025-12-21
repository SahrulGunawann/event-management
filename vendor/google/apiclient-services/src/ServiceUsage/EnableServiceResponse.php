<?php


namespace Google\Service\ServiceUsage;

class EnableServiceResponse extends \Google\Model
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


class_alias(EnableServiceResponse::class, 'Google_Service_ServiceUsage_EnableServiceResponse');
