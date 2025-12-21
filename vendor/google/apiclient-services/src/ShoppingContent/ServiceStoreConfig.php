<?php


namespace Google\Service\ShoppingContent;

class ServiceStoreConfig extends \Google\Collection
{
  protected $collection_key = 'storeCodes';
  protected $cutoffConfigType = ServiceStoreConfigCutoffConfig::class;
  protected $cutoffConfigDataType = '';
  protected $serviceRadiusType = Distance::class;
  protected $serviceRadiusDataType = '';
  
  public $storeCodes;
  
  public $storeServiceType;

  
  public function setCutoffConfig(ServiceStoreConfigCutoffConfig $cutoffConfig)
  {
    $this->cutoffConfig = $cutoffConfig;
  }
  
  public function getCutoffConfig()
  {
    return $this->cutoffConfig;
  }
  
  public function setServiceRadius(Distance $serviceRadius)
  {
    $this->serviceRadius = $serviceRadius;
  }
  
  public function getServiceRadius()
  {
    return $this->serviceRadius;
  }
  
  public function setStoreCodes($storeCodes)
  {
    $this->storeCodes = $storeCodes;
  }
  
  public function getStoreCodes()
  {
    return $this->storeCodes;
  }
  
  public function setStoreServiceType($storeServiceType)
  {
    $this->storeServiceType = $storeServiceType;
  }
  
  public function getStoreServiceType()
  {
    return $this->storeServiceType;
  }
}


class_alias(ServiceStoreConfig::class, 'Google_Service_ShoppingContent_ServiceStoreConfig');
