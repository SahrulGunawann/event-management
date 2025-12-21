<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV1ServiceConfig extends \Google\Collection
{
  protected $collection_key = 'monitoredResources';
  protected $apisType = Api::class;
  protected $apisDataType = 'array';
  protected $authenticationType = Authentication::class;
  protected $authenticationDataType = '';
  protected $documentationType = Documentation::class;
  protected $documentationDataType = '';
  protected $endpointsType = Endpoint::class;
  protected $endpointsDataType = 'array';
  protected $monitoredResourcesType = MonitoredResourceDescriptor::class;
  protected $monitoredResourcesDataType = 'array';
  protected $monitoringType = Monitoring::class;
  protected $monitoringDataType = '';
  
  public $name;
  protected $quotaType = Quota::class;
  protected $quotaDataType = '';
  
  public $title;
  protected $usageType = Usage::class;
  protected $usageDataType = '';

  
  public function setApis($apis)
  {
    $this->apis = $apis;
  }
  
  public function getApis()
  {
    return $this->apis;
  }
  
  public function setAuthentication(Authentication $authentication)
  {
    $this->authentication = $authentication;
  }
  
  public function getAuthentication()
  {
    return $this->authentication;
  }
  
  public function setDocumentation(Documentation $documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setMonitoredResources($monitoredResources)
  {
    $this->monitoredResources = $monitoredResources;
  }
  
  public function getMonitoredResources()
  {
    return $this->monitoredResources;
  }
  
  public function setMonitoring(Monitoring $monitoring)
  {
    $this->monitoring = $monitoring;
  }
  
  public function getMonitoring()
  {
    return $this->monitoring;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuota(Quota $quota)
  {
    $this->quota = $quota;
  }
  
  public function getQuota()
  {
    return $this->quota;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUsage(Usage $usage)
  {
    $this->usage = $usage;
  }
  
  public function getUsage()
  {
    return $this->usage;
  }
}


class_alias(GoogleApiServiceusageV1ServiceConfig::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV1ServiceConfig');
