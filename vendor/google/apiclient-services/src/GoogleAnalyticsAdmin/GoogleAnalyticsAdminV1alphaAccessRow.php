<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAccessRow extends \Google\Collection
{
  protected $collection_key = 'metricValues';
  protected $dimensionValuesType = GoogleAnalyticsAdminV1alphaAccessDimensionValue::class;
  protected $dimensionValuesDataType = 'array';
  protected $metricValuesType = GoogleAnalyticsAdminV1alphaAccessMetricValue::class;
  protected $metricValuesDataType = 'array';

  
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


class_alias(GoogleAnalyticsAdminV1alphaAccessRow::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAccessRow');
