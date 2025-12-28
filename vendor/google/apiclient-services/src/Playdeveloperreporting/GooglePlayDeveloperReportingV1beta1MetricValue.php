<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1MetricValue extends \Google\Model
{
  protected $decimalValueType = GoogleTypeDecimal::class;
  protected $decimalValueDataType = '';
  protected $decimalValueConfidenceIntervalType = GooglePlayDeveloperReportingV1beta1DecimalConfidenceInterval::class;
  protected $decimalValueConfidenceIntervalDataType = '';
  
  public $metric;

  
  public function setDecimalValue(GoogleTypeDecimal $decimalValue)
  {
    $this->decimalValue = $decimalValue;
  }
  
  public function getDecimalValue()
  {
    return $this->decimalValue;
  }
  
  public function setDecimalValueConfidenceInterval(GooglePlayDeveloperReportingV1beta1DecimalConfidenceInterval $decimalValueConfidenceInterval)
  {
    $this->decimalValueConfidenceInterval = $decimalValueConfidenceInterval;
  }
  
  public function getDecimalValueConfidenceInterval()
  {
    return $this->decimalValueConfidenceInterval;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1MetricValue::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1MetricValue');
