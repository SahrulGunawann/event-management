<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAccessOrderByDimensionOrderBy extends \Google\Model
{
  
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


class_alias(GoogleAnalyticsAdminV1alphaAccessOrderByDimensionOrderBy::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAccessOrderByDimensionOrderBy');
