<?php


namespace Google\Service\Baremetalsolution;

class GoogleCloudBaremetalsolutionV2LogicalInterface extends \Google\Collection
{
  protected $collection_key = 'logicalNetworkInterfaces';
  
  public $interfaceIndex;
  protected $logicalNetworkInterfacesType = LogicalNetworkInterface::class;
  protected $logicalNetworkInterfacesDataType = 'array';
  
  public $name;

  
  public function setInterfaceIndex($interfaceIndex)
  {
    $this->interfaceIndex = $interfaceIndex;
  }
  
  public function getInterfaceIndex()
  {
    return $this->interfaceIndex;
  }
  
  public function setLogicalNetworkInterfaces($logicalNetworkInterfaces)
  {
    $this->logicalNetworkInterfaces = $logicalNetworkInterfaces;
  }
  
  public function getLogicalNetworkInterfaces()
  {
    return $this->logicalNetworkInterfaces;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudBaremetalsolutionV2LogicalInterface::class, 'Google_Service_Baremetalsolution_GoogleCloudBaremetalsolutionV2LogicalInterface');
