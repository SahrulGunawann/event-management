<?php


namespace Google\Service\AnalyticsData;

class Pivot extends \Google\Collection
{
  protected $collection_key = 'orderBys';
  
  public $fieldNames;
  
  public $limit;
  
  public $metricAggregations;
  
  public $offset;
  protected $orderBysType = OrderBy::class;
  protected $orderBysDataType = 'array';

  
  public function setFieldNames($fieldNames)
  {
    $this->fieldNames = $fieldNames;
  }
  
  public function getFieldNames()
  {
    return $this->fieldNames;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setMetricAggregations($metricAggregations)
  {
    $this->metricAggregations = $metricAggregations;
  }
  
  public function getMetricAggregations()
  {
    return $this->metricAggregations;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrderBys($orderBys)
  {
    $this->orderBys = $orderBys;
  }
  
  public function getOrderBys()
  {
    return $this->orderBys;
  }
}


class_alias(Pivot::class, 'Google_Service_AnalyticsData_Pivot');
