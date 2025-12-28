<?php


namespace Google\Service\AdExchangeBuyer;

class DealTermsRubiconNonGuaranteedTerms extends \Google\Model
{
  protected $priorityPriceType = Price::class;
  protected $priorityPriceDataType = '';
  protected $standardPriceType = Price::class;
  protected $standardPriceDataType = '';

  
  public function setPriorityPrice(Price $priorityPrice)
  {
    $this->priorityPrice = $priorityPrice;
  }
  
  public function getPriorityPrice()
  {
    return $this->priorityPrice;
  }
  
  public function setStandardPrice(Price $standardPrice)
  {
    $this->standardPrice = $standardPrice;
  }
  
  public function getStandardPrice()
  {
    return $this->standardPrice;
  }
}


class_alias(DealTermsRubiconNonGuaranteedTerms::class, 'Google_Service_AdExchangeBuyer_DealTermsRubiconNonGuaranteedTerms');
