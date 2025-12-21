<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class PreferredDealTerms extends \Google\Model
{
  protected $fixedPriceType = Price::class;
  protected $fixedPriceDataType = '';

  
  public function setFixedPrice(Price $fixedPrice)
  {
    $this->fixedPrice = $fixedPrice;
  }
  
  public function getFixedPrice()
  {
    return $this->fixedPrice;
  }
}


class_alias(PreferredDealTerms::class, 'Google_Service_AuthorizedBuyersMarketplace_PreferredDealTerms');
