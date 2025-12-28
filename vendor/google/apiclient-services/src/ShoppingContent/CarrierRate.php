<?php


namespace Google\Service\ShoppingContent;

class CarrierRate extends \Google\Model
{
  
  public $carrierName;
  
  public $carrierService;
  protected $flatAdjustmentType = Price::class;
  protected $flatAdjustmentDataType = '';
  
  public $name;
  
  public $originPostalCode;
  
  public $percentageAdjustment;

  
  public function setCarrierName($carrierName)
  {
    $this->carrierName = $carrierName;
  }
  
  public function getCarrierName()
  {
    return $this->carrierName;
  }
  
  public function setCarrierService($carrierService)
  {
    $this->carrierService = $carrierService;
  }
  
  public function getCarrierService()
  {
    return $this->carrierService;
  }
  
  public function setFlatAdjustment(Price $flatAdjustment)
  {
    $this->flatAdjustment = $flatAdjustment;
  }
  
  public function getFlatAdjustment()
  {
    return $this->flatAdjustment;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginPostalCode($originPostalCode)
  {
    $this->originPostalCode = $originPostalCode;
  }
  
  public function getOriginPostalCode()
  {
    return $this->originPostalCode;
  }
  
  public function setPercentageAdjustment($percentageAdjustment)
  {
    $this->percentageAdjustment = $percentageAdjustment;
  }
  
  public function getPercentageAdjustment()
  {
    return $this->percentageAdjustment;
  }
}


class_alias(CarrierRate::class, 'Google_Service_ShoppingContent_CarrierRate');
