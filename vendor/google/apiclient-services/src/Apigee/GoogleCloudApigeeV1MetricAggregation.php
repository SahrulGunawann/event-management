<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1MetricAggregation extends \Google\Model
{
  
  public const AGGREGATION_AGGREGATION_FUNCTION_UNSPECIFIED = 'AGGREGATION_FUNCTION_UNSPECIFIED';
  
  public const AGGREGATION_AVG = 'AVG';
  
  public const AGGREGATION_SUM = 'SUM';
  
  public const AGGREGATION_MIN = 'MIN';
  
  public const AGGREGATION_MAX = 'MAX';
  
  public const AGGREGATION_COUNT_DISTINCT = 'COUNT_DISTINCT';
  
  public const ORDER_ORDER_UNSPECIFIED = 'ORDER_UNSPECIFIED';
  
  public const ORDER_ASCENDING = 'ASCENDING';
  
  public const ORDER_DESCENDING = 'DESCENDING';
  
  public $aggregation;
  
  public $name;
  
  public $order;

  
  public function setAggregation($aggregation)
  {
    $this->aggregation = $aggregation;
  }
  
  public function getAggregation()
  {
    return $this->aggregation;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrder($order)
  {
    $this->order = $order;
  }
  
  public function getOrder()
  {
    return $this->order;
  }
}


class_alias(GoogleCloudApigeeV1MetricAggregation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1MetricAggregation');
