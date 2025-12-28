<?php


namespace Google\Service\AnalyticsData;

class OrderBy extends \Google\Model
{
  
  public $desc;
  protected $dimensionType = DimensionOrderBy::class;
  protected $dimensionDataType = '';
  protected $metricType = MetricOrderBy::class;
  protected $metricDataType = '';
  protected $pivotType = PivotOrderBy::class;
  protected $pivotDataType = '';

  
  public function setDesc($desc)
  {
    $this->desc = $desc;
  }
  
  public function getDesc()
  {
    return $this->desc;
  }
  
  public function setDimension(DimensionOrderBy $dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setMetric(MetricOrderBy $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setPivot(PivotOrderBy $pivot)
  {
    $this->pivot = $pivot;
  }
  
  public function getPivot()
  {
    return $this->pivot;
  }
}


class_alias(OrderBy::class, 'Google_Service_AnalyticsData_OrderBy');
