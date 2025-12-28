<?php


namespace Google\Service\AndroidEnterprise;

class ManagedConfiguration extends \Google\Collection
{
  protected $collection_key = 'managedProperty';
  protected $configurationVariablesType = ConfigurationVariables::class;
  protected $configurationVariablesDataType = '';
  
  public $kind;
  protected $managedPropertyType = ManagedProperty::class;
  protected $managedPropertyDataType = 'array';
  
  public $productId;

  
  public function setConfigurationVariables(ConfigurationVariables $configurationVariables)
  {
    $this->configurationVariables = $configurationVariables;
  }
  
  public function getConfigurationVariables()
  {
    return $this->configurationVariables;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setManagedProperty($managedProperty)
  {
    $this->managedProperty = $managedProperty;
  }
  
  public function getManagedProperty()
  {
    return $this->managedProperty;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(ManagedConfiguration::class, 'Google_Service_AndroidEnterprise_ManagedConfiguration');
