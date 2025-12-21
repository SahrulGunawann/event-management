<?php


namespace Google\Service\Sheets;

class FilterView extends \Google\Collection
{
  protected $collection_key = 'sortSpecs';
  protected $criteriaType = FilterCriteria::class;
  protected $criteriaDataType = 'map';
  protected $filterSpecsType = FilterSpec::class;
  protected $filterSpecsDataType = 'array';
  
  public $filterViewId;
  
  public $namedRangeId;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $sortSpecsType = SortSpec::class;
  protected $sortSpecsDataType = 'array';
  
  public $tableId;
  
  public $title;

  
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
  
  public function setFilterViewId($filterViewId)
  {
    $this->filterViewId = $filterViewId;
  }
  
  public function getFilterViewId()
  {
    return $this->filterViewId;
  }
  
  public function setNamedRangeId($namedRangeId)
  {
    $this->namedRangeId = $namedRangeId;
  }
  
  public function getNamedRangeId()
  {
    return $this->namedRangeId;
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
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(FilterView::class, 'Google_Service_Sheets_FilterView');
