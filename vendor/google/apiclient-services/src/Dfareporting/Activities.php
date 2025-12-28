<?php


namespace Google\Service\Dfareporting;

class Activities extends \Google\Collection
{
  protected $collection_key = 'metricNames';
  protected $filtersType = DimensionValue::class;
  protected $filtersDataType = 'array';
  
  public $kind;
  
  public $metricNames;

  
  public function setFilters($filters)
  {
    $this->filters = $filters;
  }
  
  public function getFilters()
  {
    return $this->filters;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetricNames($metricNames)
  {
    $this->metricNames = $metricNames;
  }
  
  public function getMetricNames()
  {
    return $this->metricNames;
  }
}


class_alias(Activities::class, 'Google_Service_Dfareporting_Activities');
