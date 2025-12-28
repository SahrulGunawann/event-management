<?php


namespace Google\Service\Sheets;

class GridData extends \Google\Collection
{
  protected $collection_key = 'rowMetadata';
  protected $columnMetadataType = DimensionProperties::class;
  protected $columnMetadataDataType = 'array';
  protected $rowDataType = RowData::class;
  protected $rowDataDataType = 'array';
  protected $rowMetadataType = DimensionProperties::class;
  protected $rowMetadataDataType = 'array';
  
  public $startColumn;
  
  public $startRow;

  
  public function setColumnMetadata($columnMetadata)
  {
    $this->columnMetadata = $columnMetadata;
  }
  
  public function getColumnMetadata()
  {
    return $this->columnMetadata;
  }
  
  public function setRowData($rowData)
  {
    $this->rowData = $rowData;
  }
  
  public function getRowData()
  {
    return $this->rowData;
  }
  
  public function setRowMetadata($rowMetadata)
  {
    $this->rowMetadata = $rowMetadata;
  }
  
  public function getRowMetadata()
  {
    return $this->rowMetadata;
  }
  
  public function setStartColumn($startColumn)
  {
    $this->startColumn = $startColumn;
  }
  
  public function getStartColumn()
  {
    return $this->startColumn;
  }
  
  public function setStartRow($startRow)
  {
    $this->startRow = $startRow;
  }
  
  public function getStartRow()
  {
    return $this->startRow;
  }
}


class_alias(GridData::class, 'Google_Service_Sheets_GridData');
