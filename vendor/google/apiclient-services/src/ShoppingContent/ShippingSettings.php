<?php


namespace Google\Service\ShoppingContent;

class ShippingSettings extends \Google\Collection
{
  protected $collection_key = 'warehouses';
  
  public $accountId;
  protected $postalCodeGroupsType = PostalCodeGroup::class;
  protected $postalCodeGroupsDataType = 'array';
  protected $servicesType = Service::class;
  protected $servicesDataType = 'array';
  protected $warehousesType = Warehouse::class;
  protected $warehousesDataType = 'array';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setPostalCodeGroups($postalCodeGroups)
  {
    $this->postalCodeGroups = $postalCodeGroups;
  }
  
  public function getPostalCodeGroups()
  {
    return $this->postalCodeGroups;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
  
  public function setWarehouses($warehouses)
  {
    $this->warehouses = $warehouses;
  }
  
  public function getWarehouses()
  {
    return $this->warehouses;
  }
}


class_alias(ShippingSettings::class, 'Google_Service_ShoppingContent_ShippingSettings');
