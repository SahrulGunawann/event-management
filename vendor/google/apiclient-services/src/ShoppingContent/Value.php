<?php


namespace Google\Service\ShoppingContent;

class Value extends \Google\Model
{
  
  public $carrierRateName;
  protected $flatRateType = Price::class;
  protected $flatRateDataType = '';
  
  public $noShipping;
  
  public $pricePercentage;
  
  public $subtableName;

  
  public function setCarrierRateName($carrierRateName)
  {
    $this->carrierRateName = $carrierRateName;
  }
  
  public function getCarrierRateName()
  {
    return $this->carrierRateName;
  }
  
  public function setFlatRate(Price $flatRate)
  {
    $this->flatRate = $flatRate;
  }
  
  public function getFlatRate()
  {
    return $this->flatRate;
  }
  
  public function setNoShipping($noShipping)
  {
    $this->noShipping = $noShipping;
  }
  
  public function getNoShipping()
  {
    return $this->noShipping;
  }
  
  public function setPricePercentage($pricePercentage)
  {
    $this->pricePercentage = $pricePercentage;
  }
  
  public function getPricePercentage()
  {
    return $this->pricePercentage;
  }
  
  public function setSubtableName($subtableName)
  {
    $this->subtableName = $subtableName;
  }
  
  public function getSubtableName()
  {
    return $this->subtableName;
  }
}


class_alias(Value::class, 'Google_Service_ShoppingContent_Value');
