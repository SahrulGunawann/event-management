<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAccessOrderBy extends \Google\Model
{
  
  public $desc;
  protected $dimensionType = GoogleAnalyticsAdminV1alphaAccessOrderByDimensionOrderBy::class;
  protected $dimensionDataType = '';
  protected $metricType = GoogleAnalyticsAdminV1alphaAccessOrderByMetricOrderBy::class;
  protected $metricDataType = '';

  
  public function setDesc($desc)
  {
    $this->desc = $desc;
  }
  
  public function getDesc()
  {
    return $this->desc;
  }
  
  public function setDimension(GoogleAnalyticsAdminV1alphaAccessOrderByDimensionOrderBy $dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setMetric(GoogleAnalyticsAdminV1alphaAccessOrderByMetricOrderBy $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAccessOrderBy::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAccessOrderBy');
