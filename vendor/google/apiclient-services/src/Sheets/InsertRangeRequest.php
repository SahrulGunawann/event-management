<?php


namespace Google\Service\Sheets;

class InsertRangeRequest extends \Google\Model
{
  
  public const SHIFT_DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const SHIFT_DIMENSION_ROWS = 'ROWS';
  
  public const SHIFT_DIMENSION_COLUMNS = 'COLUMNS';
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  
  public $shiftDimension;

  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setShiftDimension($shiftDimension)
  {
    $this->shiftDimension = $shiftDimension;
  }
  
  public function getShiftDimension()
  {
    return $this->shiftDimension;
  }
}


class_alias(InsertRangeRequest::class, 'Google_Service_Sheets_InsertRangeRequest');
