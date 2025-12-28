<?php


namespace Google\Service\AdExchangeBuyer;

class DealTermsNonGuaranteedFixedPriceTerms extends \Google\Collection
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


class_alias(DealTermsNonGuaranteedFixedPriceTerms::class, 'Google_Service_AdExchangeBuyer_DealTermsNonGuaranteedFixedPriceTerms');
