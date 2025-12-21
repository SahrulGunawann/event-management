<?php


namespace Google\Service\AnalyticsData;

class CheckCompatibilityResponse extends \Google\Collection
{
  protected $collection_key = 'metricCompatibilities';
  protected $dimensionCompatibilitiesType = DimensionCompatibility::class;
  protected $dimensionCompatibilitiesDataType = 'array';
  protected $metricCompatibilitiesType = MetricCompatibility::class;
  protected $metricCompatibilitiesDataType = 'array';

  
  public function setDimensionCompatibilities($dimensionCompatibilities)
  {
    $this->dimensionCompatibilities = $dimensionCompatibilities;
  }
  
  public function getDimensionCompatibilities()
  {
    return $this->dimensionCompatibilities;
  }
  
  public function setMetricCompatibilities($metricCompatibilities)
  {
    $this->metricCompatibilities = $metricCompatibilities;
  }
  
  public function getMetricCompatibilities()
  {
    return $this->metricCompatibilities;
  }
}


class_alias(CheckCompatibilityResponse::class, 'Google_Service_AnalyticsData_CheckCompatibilityResponse');
