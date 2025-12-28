<?php


namespace Google\Service\AnalyticsReporting;

class MetricFilterClause extends \Google\Collection
{
  protected $collection_key = 'filters';
  protected $filtersType = MetricFilter::class;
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


class_alias(MetricFilterClause::class, 'Google_Service_AnalyticsReporting_MetricFilterClause');
