<?php


namespace Google\Service\AnalyticsData;

class FilterExpressionList extends \Google\Collection
{
  protected $collection_key = 'expressions';
  protected $expressionsType = FilterExpression::class;
  protected $expressionsDataType = 'array';

  
  public function setExpressions($expressions)
  {
    $this->expressions = $expressions;
  }
  
  public function getExpressions()
  {
    return $this->expressions;
  }
}


class_alias(FilterExpressionList::class, 'Google_Service_AnalyticsData_FilterExpressionList');
