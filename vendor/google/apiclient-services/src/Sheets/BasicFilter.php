<?php


namespace Google\Service\Sheets;

class BasicFilter extends \Google\Collection
{
  protected $collection_key = 'sortSpecs';
  protected $criteriaType = FilterCriteria::class;
  protected $criteriaDataType = 'map';
  protected $filterSpecsType = FilterSpec::class;
  protected $filterSpecsDataType = 'array';
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $sortSpecsType = SortSpec::class;
  protected $sortSpecsDataType = 'array';
  
  public $tableId;

  
  public function setCriteria($criteria)
  {
    $this->criteria = $criteria;
  }
  
  public function getCriteria()
  {
    return $this->criteria;
  }
  
  public function setFilterSpecs($filterSpecs)
  {
    $this->filterSpecs = $filterSpecs;
  }
  
  public function getFilterSpecs()
  {
    return $this->filterSpecs;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setSortSpecs($sortSpecs)
  {
    $this->sortSpecs = $sortSpecs;
  }
  
  public function getSortSpecs()
  {
    return $this->sortSpecs;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(BasicFilter::class, 'Google_Service_Sheets_BasicFilter');
