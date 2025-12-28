<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryMetadata extends \Google\Model
{
  
  public $customerRegion;
  
  public $definedSystem;
  
  public $environmentType;
  
  public $sapProduct;

  
  public function setCustomerRegion($customerRegion)
  {
    $this->customerRegion = $customerRegion;
  }
  
  public function getCustomerRegion()
  {
    return $this->customerRegion;
  }
  
  public function setDefinedSystem($definedSystem)
  {
    $this->definedSystem = $definedSystem;
  }
  
  public function getDefinedSystem()
  {
    return $this->definedSystem;
  }
  
  public function setEnvironmentType($environmentType)
  {
    $this->environmentType = $environmentType;
  }
  
  public function getEnvironmentType()
  {
    return $this->environmentType;
  }
  
  public function setSapProduct($sapProduct)
  {
    $this->sapProduct = $sapProduct;
  }
  
  public function getSapProduct()
  {
    return $this->sapProduct;
  }
}


class_alias(SapDiscoveryMetadata::class, 'Google_Service_WorkloadManager_SapDiscoveryMetadata');
