<?php


namespace Google\Service\Compute;

class ForwardingRuleServiceDirectoryRegistration extends \Google\Model
{
  
  public $namespace;
  
  public $service;
  
  public $serviceDirectoryRegion;

  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setServiceDirectoryRegion($serviceDirectoryRegion)
  {
    $this->serviceDirectoryRegion = $serviceDirectoryRegion;
  }
  
  public function getServiceDirectoryRegion()
  {
    return $this->serviceDirectoryRegion;
  }
}


class_alias(ForwardingRuleServiceDirectoryRegistration::class, 'Google_Service_Compute_ForwardingRuleServiceDirectoryRegistration');
