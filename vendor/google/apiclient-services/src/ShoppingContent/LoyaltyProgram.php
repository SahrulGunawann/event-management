<?php


namespace Google\Service\ShoppingContent;

class LoyaltyProgram extends \Google\Model
{
  protected $cashbackForFutureUseType = Price::class;
  protected $cashbackForFutureUseDataType = '';
  
  public $loyaltyPoints;
  
  public $memberPriceEffectiveDate;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  
  public $programLabel;
  
  public $shippingLabel;
  
  public $tierLabel;

  
  public function setCashbackForFutureUse(Price $cashbackForFutureUse)
  {
    $this->cashbackForFutureUse = $cashbackForFutureUse;
  }
  
  public function getCashbackForFutureUse()
  {
    return $this->cashbackForFutureUse;
  }
  
  public function setLoyaltyPoints($loyaltyPoints)
  {
    $this->loyaltyPoints = $loyaltyPoints;
  }
  
  public function getLoyaltyPoints()
  {
    return $this->loyaltyPoints;
  }
  
  public function setMemberPriceEffectiveDate($memberPriceEffectiveDate)
  {
    $this->memberPriceEffectiveDate = $memberPriceEffectiveDate;
  }
  
  public function getMemberPriceEffectiveDate()
  {
    return $this->memberPriceEffectiveDate;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setProgramLabel($programLabel)
  {
    $this->programLabel = $programLabel;
  }
  
  public function getProgramLabel()
  {
    return $this->programLabel;
  }
  
  public function setShippingLabel($shippingLabel)
  {
    $this->shippingLabel = $shippingLabel;
  }
  
  public function getShippingLabel()
  {
    return $this->shippingLabel;
  }
  
  public function setTierLabel($tierLabel)
  {
    $this->tierLabel = $tierLabel;
  }
  
  public function getTierLabel()
  {
    return $this->tierLabel;
  }
}


class_alias(LoyaltyProgram::class, 'Google_Service_ShoppingContent_LoyaltyProgram');
