<?php


namespace Google\Service\ShoppingContent;

class Warehouse extends \Google\Model
{
  protected $businessDayConfigType = BusinessDayConfig::class;
  protected $businessDayConfigDataType = '';
  protected $cutoffTimeType = WarehouseCutoffTime::class;
  protected $cutoffTimeDataType = '';
  
  public $handlingDays;
  
  public $name;
  protected $shippingAddressType = Address::class;
  protected $shippingAddressDataType = '';

  
  public function setBusinessDayConfig(BusinessDayConfig $businessDayConfig)
  {
    $this->businessDayConfig = $businessDayConfig;
  }
  
  public function getBusinessDayConfig()
  {
    return $this->businessDayConfig;
  }
  
  public function setCutoffTime(WarehouseCutoffTime $cutoffTime)
  {
    $this->cutoffTime = $cutoffTime;
  }
  
  public function getCutoffTime()
  {
    return $this->cutoffTime;
  }
  
  public function setHandlingDays($handlingDays)
  {
    $this->handlingDays = $handlingDays;
  }
  
  public function getHandlingDays()
  {
    return $this->handlingDays;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setShippingAddress(Address $shippingAddress)
  {
    $this->shippingAddress = $shippingAddress;
  }
  
  public function getShippingAddress()
  {
    return $this->shippingAddress;
  }
}


class_alias(Warehouse::class, 'Google_Service_ShoppingContent_Warehouse');
