<?php


namespace Google\Service\Baremetalsolution;

class GoogleCloudBaremetalsolutionV2ServerNetworkTemplateLogicalInterface extends \Google\Model
{
  
  public const TYPE_INTERFACE_TYPE_UNSPECIFIED = 'INTERFACE_TYPE_UNSPECIFIED';
  
  public const TYPE_BOND = 'BOND';
  
  public const TYPE_NIC = 'NIC';
  
  public $name;
  
  public $required;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudBaremetalsolutionV2ServerNetworkTemplateLogicalInterface::class, 'Google_Service_Baremetalsolution_GoogleCloudBaremetalsolutionV2ServerNetworkTemplateLogicalInterface');
