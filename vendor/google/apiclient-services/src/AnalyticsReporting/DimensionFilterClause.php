<?php


namespace Google\Service\AnalyticsReporting;

class DimensionFilterClause extends \Google\Collection
{
  protected $collection_key = 'filters';
  protected $filtersType = DimensionFilter::class;
  protected $filtersDataType = 'array';
  
  public $operator;

  
  public function setFilters($filters)
  {
    $this->filters = $filters;
  }
  
  public function getFilters()
  {
    return $this->filters;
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


class_alias(DimensionFilterClause::class, 'Google_Service_AnalyticsReporting_DimensionFilterClause');
