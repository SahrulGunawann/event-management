<?php


namespace Google\Service\Sheets;

class RepeatCellRequest extends \Google\Model
{
  protected $cellType = CellData::class;
  protected $cellDataType = '';
  
  public $fields;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';

  
  public function setCell(CellData $cell)
  {
    $this->cell = $cell;
  }
  
  public function getCell()
  {
    return $this->cell;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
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


class_alias(RepeatCellRequest::class, 'Google_Service_Sheets_RepeatCellRequest');
