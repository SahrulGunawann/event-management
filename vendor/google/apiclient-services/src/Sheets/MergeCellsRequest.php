<?php


namespace Google\Service\Sheets;

class MergeCellsRequest extends \Google\Model
{
  
  public const MERGE_TYPE_MERGE_ALL = 'MERGE_ALL';
  
  public const MERGE_TYPE_MERGE_COLUMNS = 'MERGE_COLUMNS';
  
  public const MERGE_TYPE_MERGE_ROWS = 'MERGE_ROWS';
  
  public $mergeType;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';

  
  public function setMergeType($mergeType)
  {
    $this->mergeType = $mergeType;
  }
  
  public function getMergeType()
  {
    return $this->mergeType;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(MergeCellsRequest::class, 'Google_Service_Sheets_MergeCellsRequest');
