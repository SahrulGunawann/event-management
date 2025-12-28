<?php


namespace Google\Service\AnalyticsData;

class Comparison extends \Google\Model
{
  
  public $comparison;
  protected $dimensionFilterType = FilterExpression::class;
  protected $dimensionFilterDataType = '';
  
  public $name;

  
  public function setComparison($comparison)
  {
    $this->comparison = $comparison;
  }
  
  public function getComparison()
  {
    return $this->comparison;
  }
  
  public function setDimensionFilter(FilterExpression $dimensionFilter)
  {
    $this->dimensionFilter = $dimensionFilter;
  }
  
  public function getDimensionFilter()
  {
    return $this->dimensionFilter;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Comparison::class, 'Google_Service_AnalyticsData_Comparison');
