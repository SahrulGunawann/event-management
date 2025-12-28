<?php


namespace Google\Service\SearchConsole;

class ApiDimensionFilter extends \Google\Model
{
  public const DIMENSION_QUERY = 'QUERY';
  public const DIMENSION_PAGE = 'PAGE';
  public const DIMENSION_COUNTRY = 'COUNTRY';
  public const DIMENSION_DEVICE = 'DEVICE';
  public const DIMENSION_SEARCH_APPEARANCE = 'SEARCH_APPEARANCE';
  public const OPERATOR_EQUALS = 'EQUALS';
  public const OPERATOR_NOT_EQUALS = 'NOT_EQUALS';
  public const OPERATOR_CONTAINS = 'CONTAINS';
  public const OPERATOR_NOT_CONTAINS = 'NOT_CONTAINS';
  public const OPERATOR_INCLUDING_REGEX = 'INCLUDING_REGEX';
  public const OPERATOR_EXCLUDING_REGEX = 'EXCLUDING_REGEX';
  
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


class_alias(ApiDimensionFilter::class, 'Google_Service_SearchConsole_ApiDimensionFilter');
