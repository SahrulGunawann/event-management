<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleRangeExpectation extends \Google\Model
{
  
  public $maxValue;
  
  public $minValue;
  
  public $strictMaxEnabled;
  
  public $strictMinEnabled;

  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setStrictMaxEnabled($strictMaxEnabled)
  {
    $this->strictMaxEnabled = $strictMaxEnabled;
  }
  
  public function getStrictMaxEnabled()
  {
    return $this->strictMaxEnabled;
  }
  
  public function setStrictMinEnabled($strictMinEnabled)
  {
    $this->strictMinEnabled = $strictMinEnabled;
  }
  
  public function getStrictMinEnabled()
  {
    return $this->strictMinEnabled;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityRuleRangeExpectation::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleRangeExpectation');
