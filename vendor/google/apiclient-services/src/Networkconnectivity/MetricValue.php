<?php


namespace Google\Service\Networkconnectivity;

class MetricValue extends \Google\Model
{
  public $boolValue;
  protected $distributionValueType = Distribution::class;
  protected $distributionValueDataType = '';
  public $doubleValue;
  public $endTime;
  public $int64Value;
  public $labels;
  protected $moneyValueType = Money::class;
  protected $moneyValueDataType = '';
  public $startTime;
  public $stringValue;

  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setDistributionValue(Distribution $distributionValue)
  {
    $this->distributionValue = $distributionValue;
  }
  
  public function getDistributionValue()
  {
    return $this->distributionValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  public function getEndTime()
  {
    return $this->endTime;
  }
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMoneyValue(Money $moneyValue)
  {
    $this->moneyValue = $moneyValue;
  }
  
  public function getMoneyValue()
  {
    return $this->moneyValue;
  }
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  public function getStartTime()
  {
    return $this->startTime;
  }
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(MetricValue::class, 'Google_Service_Networkconnectivity_MetricValue');
