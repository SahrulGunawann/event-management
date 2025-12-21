<?php


namespace Google\Service\AnalyticsData;

class DimensionOrderBy extends \Google\Model
{
  
  public const ORDER_TYPE_ORDER_TYPE_UNSPECIFIED = 'ORDER_TYPE_UNSPECIFIED';
  
  public const ORDER_TYPE_ALPHANUMERIC = 'ALPHANUMERIC';
  
  public const ORDER_TYPE_CASE_INSENSITIVE_ALPHANUMERIC = 'CASE_INSENSITIVE_ALPHANUMERIC';
  
  public const ORDER_TYPE_NUMERIC = 'NUMERIC';
  
  public $dimensionName;
  
  public $orderType;

  
  public function setDimensionName($dimensionName)
  {
    $this->dimensionName = $dimensionName;
  }
  
  public function getDimensionName()
  {
    return $this->dimensionName;
  }
  
  public function setOrderType($orderType)
  {
    $this->orderType = $orderType;
  }
  
  public function getOrderType()
  {
    return $this->orderType;
  }
}


class_alias(DimensionOrderBy::class, 'Google_Service_AnalyticsData_DimensionOrderBy');
