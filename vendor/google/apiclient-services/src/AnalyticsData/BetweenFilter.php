<?php


namespace Google\Service\AnalyticsData;

class BetweenFilter extends \Google\Model
{
  protected $fromValueType = NumericValue::class;
  protected $fromValueDataType = '';
  protected $toValueType = NumericValue::class;
  protected $toValueDataType = '';

  
  public function setFromValue(NumericValue $fromValue)
  {
    $this->fromValue = $fromValue;
  }
  
  public function getFromValue()
  {
    return $this->fromValue;
  }
  
  public function setToValue(NumericValue $toValue)
  {
    $this->toValue = $toValue;
  }
  
  public function getToValue()
  {
    return $this->toValue;
  }
}


class_alias(BetweenFilter::class, 'Google_Service_AnalyticsData_BetweenFilter');
