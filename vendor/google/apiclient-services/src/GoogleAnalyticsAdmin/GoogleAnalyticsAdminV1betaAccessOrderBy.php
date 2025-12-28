<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessOrderBy extends \Google\Model
{
  
  public $desc;
  protected $dimensionType = GoogleAnalyticsAdminV1betaAccessOrderByDimensionOrderBy::class;
  protected $dimensionDataType = '';
  protected $metricType = GoogleAnalyticsAdminV1betaAccessOrderByMetricOrderBy::class;
  protected $metricDataType = '';

  
  public function setDesc($desc)
  {
    $this->desc = $desc;
  }
  
  public function getDesc()
  {
    return $this->desc;
  }
  
  public function setDimension(GoogleAnalyticsAdminV1betaAccessOrderByDimensionOrderBy $dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setMetric(GoogleAnalyticsAdminV1betaAccessOrderByMetricOrderBy $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccessOrderBy::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessOrderBy');
