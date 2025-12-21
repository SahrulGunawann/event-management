<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesFloodlightActivityConversionSignal extends \Google\Model
{
  
  public const CONVERSION_COUNTING_CONVERSION_COUNTING_UNSPECIFIED = 'CONVERSION_COUNTING_UNSPECIFIED';
  
  public const CONVERSION_COUNTING_ALL_CONVERSIONS = 'ALL_CONVERSIONS';
  
  public const CONVERSION_COUNTING_POST_CLICK = 'POST_CLICK';
  
  public const CONVERSION_COUNTING_POST_VIEW = 'POST_VIEW';
  
  public const COUNTING_METHOD_COUNTING_METHOD_UNSPECIFIED = 'COUNTING_METHOD_UNSPECIFIED';
  
  public const COUNTING_METHOD_CONVERSIONS_COUNT = 'CONVERSIONS_COUNT';
  
  public const COUNTING_METHOD_SALES_QUANTITY = 'SALES_QUANTITY';
  
  public const COUNTING_METHOD_SALES_VALUE = 'SALES_VALUE';
  
  public const COUNTING_METHOD_UNIQUE_COUNT = 'UNIQUE_COUNT';
  
  public $conversionCounting;
  
  public $countingMethod;
  
  public $floodlightActivityId;

  
  public function setConversionCounting($conversionCounting)
  {
    $this->conversionCounting = $conversionCounting;
  }
  
  public function getConversionCounting()
  {
    return $this->conversionCounting;
  }
  
  public function setCountingMethod($countingMethod)
  {
    $this->countingMethod = $countingMethod;
  }
  
  public function getCountingMethod()
  {
    return $this->countingMethod;
  }
  
  public function setFloodlightActivityId($floodlightActivityId)
  {
    $this->floodlightActivityId = $floodlightActivityId;
  }
  
  public function getFloodlightActivityId()
  {
    return $this->floodlightActivityId;
  }
}


class_alias(AlgorithmRulesFloodlightActivityConversionSignal::class, 'Google_Service_DisplayVideo_AlgorithmRulesFloodlightActivityConversionSignal');
