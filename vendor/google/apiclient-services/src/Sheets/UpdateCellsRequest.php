<?php


namespace Google\Service\Sheets;

class UpdateCellsRequest extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $fields;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $rowsType = RowData::class;
  protected $rowsDataType = 'array';
  protected $startType = GridCoordinate::class;
  protected $startDataType = '';

  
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
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setStart(GridCoordinate $start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(UpdateCellsRequest::class, 'Google_Service_Sheets_UpdateCellsRequest');
