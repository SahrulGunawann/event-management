<?php


namespace Google\Service\Config;

class ResourceDrift extends \Google\Collection
{
  protected $collection_key = 'propertyDrifts';
  
  public $name;
  protected $propertyDriftsType = PropertyDrift::class;
  protected $propertyDriftsDataType = 'array';
  protected $terraformInfoType = ResourceDriftTerraformInfo::class;
  protected $terraformInfoDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPropertyDrifts($propertyDrifts)
  {
    $this->propertyDrifts = $propertyDrifts;
  }
  
  public function getPropertyDrifts()
  {
    return $this->propertyDrifts;
  }
  
  public function setTerraformInfo(ResourceDriftTerraformInfo $terraformInfo)
  {
    $this->terraformInfo = $terraformInfo;
  }
  
  public function getTerraformInfo()
  {
    return $this->terraformInfo;
  }
}


class_alias(ResourceDrift::class, 'Google_Service_Config_ResourceDrift');
