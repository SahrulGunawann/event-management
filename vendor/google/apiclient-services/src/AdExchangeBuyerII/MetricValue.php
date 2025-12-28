<?php


namespace Google\Service\AdExchangeBuyerII;

class MetricValue extends \Google\Model
{
  
  public $value;
  
  public $variance;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setVariance($variance)
  {
    $this->variance = $variance;
  }
  
  public function getVariance()
  {
    return $this->variance;
  }
}


class_alias(MetricValue::class, 'Google_Service_AdExchangeBuyerII_MetricValue');
