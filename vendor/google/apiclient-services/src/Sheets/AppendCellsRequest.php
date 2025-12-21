<?php


namespace Google\Service\Sheets;

class AppendCellsRequest extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $fields;
  protected $rowsType = RowData::class;
  protected $rowsDataType = 'array';
  
  public $sheetId;
  
  public $tableId;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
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


class_alias(AppendCellsRequest::class, 'Google_Service_Sheets_AppendCellsRequest');
