<?php


namespace Google\Service\AnalyticsReporting;

class OrderBy extends \Google\Model
{
  
  public $fieldName;
  
  public $orderType;
  
  public $sortOrder;

  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setOrderType($orderType)
  {
    $this->orderType = $orderType;
  }
  
  public function getOrderType()
  {
    return $this->orderType;
  }
  
  public function setSortOrder($sortOrder)
  {
    $this->sortOrder = $sortOrder;
  }
  
  public function getSortOrder()
  {
    return $this->sortOrder;
  }
}


class_alias(OrderBy::class, 'Google_Service_AnalyticsReporting_OrderBy');
