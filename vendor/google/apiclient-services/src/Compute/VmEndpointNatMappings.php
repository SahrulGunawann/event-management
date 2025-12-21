<?php


namespace Google\Service\Compute;

class VmEndpointNatMappings extends \Google\Collection
{
  protected $collection_key = 'interfaceNatMappings';
  
  public $instanceName;
  protected $interfaceNatMappingsType = VmEndpointNatMappingsInterfaceNatMappings::class;
  protected $interfaceNatMappingsDataType = 'array';

  
  public function setInstanceName($instanceName)
  {
    $this->instanceName = $instanceName;
  }
  
  public function getInstanceName()
  {
    return $this->instanceName;
  }
  
  public function setInterfaceNatMappings($interfaceNatMappings)
  {
    $this->interfaceNatMappings = $interfaceNatMappings;
  }
  
  public function getInterfaceNatMappings()
  {
    return $this->interfaceNatMappings;
  }
}


class_alias(VmEndpointNatMappings::class, 'Google_Service_Compute_VmEndpointNatMappings');
