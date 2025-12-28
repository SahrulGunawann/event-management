<?php


namespace Google\Service\ShoppingContent;

class Service extends \Google\Collection
{
  protected $collection_key = 'rateGroups';
  
  public $active;
  
  public $currency;
  
  public $deliveryCountry;
  protected $deliveryTimeType = DeliveryTime::class;
  protected $deliveryTimeDataType = '';
  
  public $eligibility;
  protected $minimumOrderValueType = Price::class;
  protected $minimumOrderValueDataType = '';
  protected $minimumOrderValueTableType = MinimumOrderValueTable::class;
  protected $minimumOrderValueTableDataType = '';
  
  public $name;
  protected $pickupServiceType = PickupCarrierService::class;
  protected $pickupServiceDataType = '';
  protected $rateGroupsType = RateGroup::class;
  protected $rateGroupsDataType = 'array';
  
  public $shipmentType;
  protected $storeConfigType = ServiceStoreConfig::class;
  protected $storeConfigDataType = '';

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
  }
  
  public function setDeliveryCountry($deliveryCountry)
  {
    $this->deliveryCountry = $deliveryCountry;
  }
  
  public function getDeliveryCountry()
  {
    return $this->deliveryCountry;
  }
  
  public function setDeliveryTime(DeliveryTime $deliveryTime)
  {
    $this->deliveryTime = $deliveryTime;
  }
  
  public function getDeliveryTime()
  {
    return $this->deliveryTime;
  }
  
  public function setEligibility($eligibility)
  {
    $this->eligibility = $eligibility;
  }
  
  public function getEligibility()
  {
    return $this->eligibility;
  }
  
  public function setMinimumOrderValue(Price $minimumOrderValue)
  {
    $this->minimumOrderValue = $minimumOrderValue;
  }
  
  public function getMinimumOrderValue()
  {
    return $this->minimumOrderValue;
  }
  
  public function setMinimumOrderValueTable(MinimumOrderValueTable $minimumOrderValueTable)
  {
    $this->minimumOrderValueTable = $minimumOrderValueTable;
  }
  
  public function getMinimumOrderValueTable()
  {
    return $this->minimumOrderValueTable;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPickupService(PickupCarrierService $pickupService)
  {
    $this->pickupService = $pickupService;
  }
  
  public function getPickupService()
  {
    return $this->pickupService;
  }
  
  public function setRateGroups($rateGroups)
  {
    $this->rateGroups = $rateGroups;
  }
  
  public function getRateGroups()
  {
    return $this->rateGroups;
  }
  
  public function setShipmentType($shipmentType)
  {
    $this->shipmentType = $shipmentType;
  }
  
  public function getShipmentType()
  {
    return $this->shipmentType;
  }
  
  public function setStoreConfig(ServiceStoreConfig $storeConfig)
  {
    $this->storeConfig = $storeConfig;
  }
  
  public function getStoreConfig()
  {
    return $this->storeConfig;
  }
}


class_alias(Service::class, 'Google_Service_ShoppingContent_Service');
