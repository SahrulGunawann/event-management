<?php


namespace Google\Service\AnalyticsData;

class Dimension extends \Google\Model
{
  protected $dimensionExpressionType = DimensionExpression::class;
  protected $dimensionExpressionDataType = '';
  
  public $name;

  
  public function setDimensionExpression(DimensionExpression $dimensionExpression)
  {
    $this->dimensionExpression = $dimensionExpression;
  }
  
  public function getDimensionExpression()
  {
    return $this->dimensionExpression;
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


class_alias(Dimension::class, 'Google_Service_AnalyticsData_Dimension');
