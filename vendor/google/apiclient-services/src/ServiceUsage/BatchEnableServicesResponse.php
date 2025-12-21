<?php


namespace Google\Service\ServiceUsage;

class BatchEnableServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  protected $failuresType = EnableFailure::class;
  protected $failuresDataType = 'array';
  protected $servicesType = GoogleApiServiceusageV1Service::class;
  protected $servicesDataType = 'array';

  
  public function setFailures($failures)
  {
    $this->failures = $failures;
  }
  
  public function getFailures()
  {
    return $this->failures;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(BatchEnableServicesResponse::class, 'Google_Service_ServiceUsage_BatchEnableServicesResponse');
