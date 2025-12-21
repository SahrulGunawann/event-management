<?php


namespace Google\Service\Webmasters;

class ApiDimensionFilter extends \Google\Model
{
  public $dimension;
  public $expression;
  public $operator;

  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  public function getDimension()
  {
    return $this->dimension;
  }
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  public function getExpression()
  {
    return $this->expression;
  }
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  public function getOperator()
  {
    return $this->operator;
  }
}


class_alias(ApiDimensionFilter::class, 'Google_Service_Webmasters_ApiDimensionFilter');
