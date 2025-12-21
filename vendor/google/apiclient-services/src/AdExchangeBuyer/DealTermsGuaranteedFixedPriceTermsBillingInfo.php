<?php


namespace Google\Service\AdExchangeBuyer;

class DealTermsGuaranteedFixedPriceTermsBillingInfo extends \Google\Model
{
  public $currencyConversionTimeMs;
  public $dfpLineItemId;
  public $originalContractedQuantity;
  protected $priceType = Price::class;
  protected $priceDataType = '';

  public function setCurrencyConversionTimeMs($currencyConversionTimeMs)
  {
    $this->currencyConversionTimeMs = $currencyConversionTimeMs;
  }
  public function getCurrencyConversionTimeMs()
  {
    return $this->currencyConversionTimeMs;
  }
  public function setDfpLineItemId($dfpLineItemId)
  {
    $this->dfpLineItemId = $dfpLineItemId;
  }
  public function getDfpLineItemId()
  {
    return $this->dfpLineItemId;
  }
  public function setOriginalContractedQuantity($originalContractedQuantity)
  {
    $this->originalContractedQuantity = $originalContractedQuantity;
  }
  public function getOriginalContractedQuantity()
  {
    return $this->originalContractedQuantity;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
}


class_alias(DealTermsGuaranteedFixedPriceTermsBillingInfo::class, 'Google_Service_AdExchangeBuyer_DealTermsGuaranteedFixedPriceTermsBillingInfo');
