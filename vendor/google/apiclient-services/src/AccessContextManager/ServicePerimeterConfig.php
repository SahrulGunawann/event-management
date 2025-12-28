<?php


namespace Google\Service\AccessContextManager;

class ServicePerimeterConfig extends \Google\Collection
{
  protected $collection_key = 'restrictedServices';
  
  public $accessLevels;
  protected $egressPoliciesType = EgressPolicy::class;
  protected $egressPoliciesDataType = 'array';
  protected $ingressPoliciesType = IngressPolicy::class;
  protected $ingressPoliciesDataType = 'array';
  
  public $resources;
  
  public $restrictedServices;
  protected $vpcAccessibleServicesType = VpcAccessibleServices::class;
  protected $vpcAccessibleServicesDataType = '';

  
  public function setAccessLevels($accessLevels)
  {
    $this->accessLevels = $accessLevels;
  }
  
  public function getAccessLevels()
  {
    return $this->accessLevels;
  }
  
  public function setEgressPolicies($egressPolicies)
  {
    $this->egressPolicies = $egressPolicies;
  }
  
  public function getEgressPolicies()
  {
    return $this->egressPolicies;
  }
  
  public function setIngressPolicies($ingressPolicies)
  {
    $this->ingressPolicies = $ingressPolicies;
  }
  
  public function getIngressPolicies()
  {
    return $this->ingressPolicies;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setRestrictedServices($restrictedServices)
  {
    $this->restrictedServices = $restrictedServices;
  }
  
  public function getRestrictedServices()
  {
    return $this->restrictedServices;
  }
  
  public function setVpcAccessibleServices(VpcAccessibleServices $vpcAccessibleServices)
  {
    $this->vpcAccessibleServices = $vpcAccessibleServices;
  }
  
  public function getVpcAccessibleServices()
  {
    return $this->vpcAccessibleServices;
  }
}


class_alias(ServicePerimeterConfig::class, 'Google_Service_AccessContextManager_ServicePerimeterConfig');
