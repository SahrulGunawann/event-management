<?php


namespace Google\Service\ServiceManagement;

class UndeleteServiceResponse extends \Google\Model
{
  protected $serviceType = ManagedService::class;
  protected $serviceDataType = '';

  
  public function setService(ManagedService $service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(UndeleteServiceResponse::class, 'Google_Service_ServiceManagement_UndeleteServiceResponse');
