<?php


namespace Google\Service\AdExchangeBuyerII;

class NonGuaranteedFixedPriceTerms extends \Google\Collection
{
  protected $collection_key = 'fixedPrices';
  protected $fixedPricesType = PricePerBuyer::class;
  protected $fixedPricesDataType = 'array';

  
  public function setFixedPrices($fixedPrices)
  {
    $this->fixedPrices = $fixedPrices;
  }
  
  public function getFixedPrices()
  {
    return $this->fixedPrices;
  }
}


class_alias(NonGuaranteedFixedPriceTerms::class, 'Google_Service_AdExchangeBuyerII_NonGuaranteedFixedPriceTerms');
