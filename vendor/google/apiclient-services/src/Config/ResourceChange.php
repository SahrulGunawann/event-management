<?php


namespace Google\Service\Config;

class ResourceChange extends \Google\Collection
{
  
  public const INTENT_INTENT_UNSPECIFIED = 'INTENT_UNSPECIFIED';
  
  public const INTENT_CREATE = 'CREATE';
  
  public const INTENT_UPDATE = 'UPDATE';
  
  public const INTENT_DELETE = 'DELETE';
  
  public const INTENT_RECREATE = 'RECREATE';
  
  public const INTENT_UNCHANGED = 'UNCHANGED';
  protected $collection_key = 'propertyChanges';
  
  public $intent;
  
  public $name;
  protected $propertyChangesType = PropertyChange::class;
  protected $propertyChangesDataType = 'array';
  protected $terraformInfoType = ResourceChangeTerraformInfo::class;
  protected $terraformInfoDataType = '';

  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPropertyChanges($propertyChanges)
  {
    $this->propertyChanges = $propertyChanges;
  }
  
  public function getPropertyChanges()
  {
    return $this->propertyChanges;
  }
  
  public function setTerraformInfo(ResourceChangeTerraformInfo $terraformInfo)
  {
    $this->terraformInfo = $terraformInfo;
  }
  
  public function getTerraformInfo()
  {
    return $this->terraformInfo;
  }
}


class_alias(ResourceChange::class, 'Google_Service_Config_ResourceChange');
