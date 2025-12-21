<?php


namespace Google\Service\ServiceUsage;

class BatchGetServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  protected $servicesType = GoogleApiServiceusageV1Service::class;
  protected $servicesDataType = 'array';

  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(BatchGetServicesResponse::class, 'Google_Service_ServiceUsage_BatchGetServicesResponse');
