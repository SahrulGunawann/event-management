<?php


namespace Google\Service\ShoppingContent;

class PriceCompetitiveness extends \Google\Model
{
  
  public $benchmarkPriceCurrencyCode;
  
  public $benchmarkPriceMicros;
  
  public $countryCode;

  
  public function setBenchmarkPriceCurrencyCode($benchmarkPriceCurrencyCode)
  {
    $this->benchmarkPriceCurrencyCode = $benchmarkPriceCurrencyCode;
  }
  
  public function getBenchmarkPriceCurrencyCode()
  {
    return $this->benchmarkPriceCurrencyCode;
  }
  
  public function setBenchmarkPriceMicros($benchmarkPriceMicros)
  {
    $this->benchmarkPriceMicros = $benchmarkPriceMicros;
  }
  
  public function getBenchmarkPriceMicros()
  {
    return $this->benchmarkPriceMicros;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
}


class_alias(PriceCompetitiveness::class, 'Google_Service_ShoppingContent_PriceCompetitiveness');
