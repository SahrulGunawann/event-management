<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1DimensionValue extends \Google\Model
{
  
  public $dimension;
  
  public $int64Value;
  
  public $stringValue;
  
  public $valueLabel;

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setValueLabel($valueLabel)
  {
    $this->valueLabel = $valueLabel;
  }
  
  public function getValueLabel()
  {
    return $this->valueLabel;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1DimensionValue::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1DimensionValue');
