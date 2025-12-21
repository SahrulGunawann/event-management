<?php


namespace Google\Service\Sheets;

class SortRangeRequest extends \Google\Collection
{
  protected $collection_key = 'sortSpecs';
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $sortSpecsType = SortSpec::class;
  protected $sortSpecsDataType = 'array';

  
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
}


class_alias(SortRangeRequest::class, 'Google_Service_Sheets_SortRangeRequest');
