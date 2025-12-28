<?php


namespace Google\Service\Baremetalsolution;

class ServerNetworkTemplate extends \Google\Collection
{
  protected $collection_key = 'logicalInterfaces';
  
  public $applicableInstanceTypes;
  protected $logicalInterfacesType = GoogleCloudBaremetalsolutionV2ServerNetworkTemplateLogicalInterface::class;
  protected $logicalInterfacesDataType = 'array';
  
  public $name;

  
  public function setApplicableInstanceTypes($applicableInstanceTypes)
  {
    $this->applicableInstanceTypes = $applicableInstanceTypes;
  }
  
  public function getApplicableInstanceTypes()
  {
    return $this->applicableInstanceTypes;
  }
  
  public function setLogicalInterfaces($logicalInterfaces)
  {
    $this->logicalInterfaces = $logicalInterfaces;
  }
  
  public function getLogicalInterfaces()
  {
    return $this->logicalInterfaces;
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


class_alias(ServerNetworkTemplate::class, 'Google_Service_Baremetalsolution_ServerNetworkTemplate');
