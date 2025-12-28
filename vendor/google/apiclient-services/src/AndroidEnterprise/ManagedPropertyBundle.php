<?php


namespace Google\Service\AndroidEnterprise;

class ManagedPropertyBundle extends \Google\Collection
{
  protected $collection_key = 'managedProperty';
  protected $managedPropertyType = ManagedProperty::class;
  protected $managedPropertyDataType = 'array';

  
  public function setManagedProperty($managedProperty)
  {
    $this->managedProperty = $managedProperty;
  }
  
  public function getManagedProperty()
  {
    return $this->managedProperty;
  }
}


class_alias(ManagedPropertyBundle::class, 'Google_Service_AndroidEnterprise_ManagedPropertyBundle');
