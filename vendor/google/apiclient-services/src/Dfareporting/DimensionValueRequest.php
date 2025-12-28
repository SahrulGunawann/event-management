<?php


namespace Google\Service\Dfareporting;

class DimensionValueRequest extends \Google\Collection
{
  protected $collection_key = 'filters';
  
  public $dimensionName;
  
  public $endDate;
  protected $filtersType = DimensionFilter::class;
  protected $filtersDataType = 'array';
  
  public $kind;
  
  public $startDate;

  
  public function setDimensionName($dimensionName)
  {
    $this->dimensionName = $dimensionName;
  }
  
  public function getDimensionName()
  {
    return $this->dimensionName;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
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
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(DimensionValueRequest::class, 'Google_Service_Dfareporting_DimensionValueRequest');
