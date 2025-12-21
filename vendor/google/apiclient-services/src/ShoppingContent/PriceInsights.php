<?php


namespace Google\Service\ShoppingContent;

class PriceInsights extends \Google\Model
{
  
  public const EFFECTIVENESS_EFFECTIVENESS_UNSPECIFIED = 'EFFECTIVENESS_UNSPECIFIED';
  
  public const EFFECTIVENESS_LOW = 'LOW';
  
  public const EFFECTIVENESS_MEDIUM = 'MEDIUM';
  
  public const EFFECTIVENESS_HIGH = 'HIGH';
  
  public $effectiveness;
  
  public $predictedClicksChangeFraction;
  
  public $predictedConversionsChangeFraction;
  
  public $predictedGrossProfitChangeFraction;
  
  public $predictedImpressionsChangeFraction;
  
  public $predictedMonthlyGrossProfitChangeCurrencyCode;
  
  public $predictedMonthlyGrossProfitChangeMicros;
  
  public $suggestedPriceCurrencyCode;
  
  public $suggestedPriceMicros;

  
  public function setEffectiveness($effectiveness)
  {
    $this->effectiveness = $effectiveness;
  }
  
  public function getEffectiveness()
  {
    return $this->effectiveness;
  }
  public function setPredictedClicksChangeFraction($predictedClicksChangeFraction)
  {
    $this->predictedClicksChangeFraction = $predictedClicksChangeFraction;
  }
  public function getPredictedClicksChangeFraction()
  {
    return $this->predictedClicksChangeFraction;
  }
  public function setPredictedConversionsChangeFraction($predictedConversionsChangeFraction)
  {
    $this->predictedConversionsChangeFraction = $predictedConversionsChangeFraction;
  }
  public function getPredictedConversionsChangeFraction()
  {
    return $this->predictedConversionsChangeFraction;
  }
  public function setPredictedGrossProfitChangeFraction($predictedGrossProfitChangeFraction)
  {
    $this->predictedGrossProfitChangeFraction = $predictedGrossProfitChangeFraction;
  }
  public function getPredictedGrossProfitChangeFraction()
  {
    return $this->predictedGrossProfitChangeFraction;
  }
  public function setPredictedImpressionsChangeFraction($predictedImpressionsChangeFraction)
  {
    $this->predictedImpressionsChangeFraction = $predictedImpressionsChangeFraction;
  }
  public function getPredictedImpressionsChangeFraction()
  {
    return $this->predictedImpressionsChangeFraction;
  }
  
  public function setPredictedMonthlyGrossProfitChangeCurrencyCode($predictedMonthlyGrossProfitChangeCurrencyCode)
  {
    $this->predictedMonthlyGrossProfitChangeCurrencyCode = $predictedMonthlyGrossProfitChangeCurrencyCode;
  }
  
  public function getPredictedMonthlyGrossProfitChangeCurrencyCode()
  {
    return $this->predictedMonthlyGrossProfitChangeCurrencyCode;
  }
  
  public function setPredictedMonthlyGrossProfitChangeMicros($predictedMonthlyGrossProfitChangeMicros)
  {
    $this->predictedMonthlyGrossProfitChangeMicros = $predictedMonthlyGrossProfitChangeMicros;
  }
  
  public function getPredictedMonthlyGrossProfitChangeMicros()
  {
    return $this->predictedMonthlyGrossProfitChangeMicros;
  }
  
  public function setSuggestedPriceCurrencyCode($suggestedPriceCurrencyCode)
  {
    $this->suggestedPriceCurrencyCode = $suggestedPriceCurrencyCode;
  }
  
  public function getSuggestedPriceCurrencyCode()
  {
    return $this->suggestedPriceCurrencyCode;
  }
  
  public function setSuggestedPriceMicros($suggestedPriceMicros)
  {
    $this->suggestedPriceMicros = $suggestedPriceMicros;
  }
  
  public function getSuggestedPriceMicros()
  {
    return $this->suggestedPriceMicros;
  }
}


class_alias(PriceInsights::class, 'Google_Service_ShoppingContent_PriceInsights');
