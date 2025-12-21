<?php


namespace Google\Service\ServiceConsumerManagement;

class TenancyUnit extends \Google\Collection
{
  protected $collection_key = 'tenantResources';
  
  public $consumer;
  
  public $createTime;
  
  public $name;
  
  public $service;
  protected $tenantResourcesType = TenantResource::class;
  protected $tenantResourcesDataType = 'array';

  
  public function setConsumer($consumer)
  {
    $this->consumer = $consumer;
  }
  
  public function getConsumer()
  {
    return $this->consumer;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setTenantResources($tenantResources)
  {
    $this->tenantResources = $tenantResources;
  }
  
  public function getTenantResources()
  {
    return $this->tenantResources;
  }
}


class_alias(TenancyUnit::class, 'Google_Service_ServiceConsumerManagement_TenancyUnit');
