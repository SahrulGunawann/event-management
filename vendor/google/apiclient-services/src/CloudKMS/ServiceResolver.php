<?php


namespace Google\Service\CloudKMS;

class ServiceResolver extends \Google\Collection
{
  protected $collection_key = 'serverCertificates';
  
  public $endpointFilter;
  
  public $hostname;
  protected $serverCertificatesType = Certificate::class;
  protected $serverCertificatesDataType = 'array';
  
  public $serviceDirectoryService;

  
  public function setEndpointFilter($endpointFilter)
  {
    $this->endpointFilter = $endpointFilter;
  }
  
  public function getEndpointFilter()
  {
    return $this->endpointFilter;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setServerCertificates($serverCertificates)
  {
    $this->serverCertificates = $serverCertificates;
  }
  
  public function getServerCertificates()
  {
    return $this->serverCertificates;
  }
  
  public function setServiceDirectoryService($serviceDirectoryService)
  {
    $this->serviceDirectoryService = $serviceDirectoryService;
  }
  
  public function getServiceDirectoryService()
  {
    return $this->serviceDirectoryService;
  }
}


class_alias(ServiceResolver::class, 'Google_Service_CloudKMS_ServiceResolver');
