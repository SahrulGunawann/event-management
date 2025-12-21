<?php


namespace Google\Service\Docs;

class UpdateTableCellStyleRequest extends \Google\Model
{
  
  public $fields;
  protected $tableCellStyleType = TableCellStyle::class;
  protected $tableCellStyleDataType = '';
  protected $tableRangeType = TableRange::class;
  protected $tableRangeDataType = '';
  protected $tableStartLocationType = Location::class;
  protected $tableStartLocationDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setTableCellStyle(TableCellStyle $tableCellStyle)
  {
    $this->tableCellStyle = $tableCellStyle;
  }
  
  public function getTableCellStyle()
  {
    return $this->tableCellStyle;
  }
  
  public function setTableRange(TableRange $tableRange)
  {
    $this->tableRange = $tableRange;
  }
  
  public function getTableRange()
  {
    return $this->tableRange;
  }
  
  public function setTableStartLocation(Location $tableStartLocation)
  {
    $this->tableStartLocation = $tableStartLocation;
  }
  
  public function getTableStartLocation()
  {
    return $this->tableStartLocation;
  }
}


class_alias(UpdateTableCellStyleRequest::class, 'Google_Service_Docs_UpdateTableCellStyleRequest');
