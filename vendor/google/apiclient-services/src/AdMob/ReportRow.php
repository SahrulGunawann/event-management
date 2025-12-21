<?php


namespace Google\Service\AdMob;

class ReportRow extends \Google\Model
{
  protected $dimensionValuesType = ReportRowDimensionValue::class;
  protected $dimensionValuesDataType = 'map';
  protected $metricValuesType = ReportRowMetricValue::class;
  protected $metricValuesDataType = 'map';

  
  public function setDimensionValues($dimensionValues)
  {
    $this->dimensionValues = $dimensionValues;
  }
  
  public function getDimensionValues()
  {
    return $this->dimensionValues;
  }
  
  public function setMetricValues($metricValues)
  {
    $this->metricValues = $metricValues;
  }
  
  public function getMetricValues()
  {
    return $this->metricValues;
  }
}


class_alias(ReportRow::class, 'Google_Service_AdMob_ReportRow');
