<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSRegressionMetricsEntry extends \Google\Model
{
  
  public $predictedValue;
  
  public $trueValue;

  
  public function setPredictedValue($predictedValue)
  {
    $this->predictedValue = $predictedValue;
  }
  
  public function getPredictedValue()
  {
    return $this->predictedValue;
  }
  
  public function setTrueValue($trueValue)
  {
    $this->trueValue = $trueValue;
  }
  
  public function getTrueValue()
  {
    return $this->trueValue;
  }
}


class_alias(XPSRegressionMetricsEntry::class, 'Google_Service_CloudNaturalLanguage_XPSRegressionMetricsEntry');
