<?php


namespace Google\Service\AnalyticsData;

class PivotSelection extends \Google\Model
{
  
  public $dimensionName;
  
  public $dimensionValue;

  
  public function setDimensionName($dimensionName)
  {
    $this->dimensionName = $dimensionName;
  }
  
  public function getDimensionName()
  {
    return $this->dimensionName;
  }
  
  public function setDimensionValue($dimensionValue)
  {
    $this->dimensionValue = $dimensionValue;
  }
  
  public function getDimensionValue()
  {
    return $this->dimensionValue;
  }
}


class_alias(PivotSelection::class, 'Google_Service_AnalyticsData_PivotSelection');
