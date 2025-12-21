<?php


namespace Google\Service\Docs;

class UpdateTableRowStyleRequest extends \Google\Collection
{
  protected $collection_key = 'rowIndices';
  
  public $fields;
  
  public $rowIndices;
  protected $tableRowStyleType = TableRowStyle::class;
  protected $tableRowStyleDataType = '';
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
  
  public function setRowIndices($rowIndices)
  {
    $this->rowIndices = $rowIndices;
  }
  
  public function getRowIndices()
  {
    return $this->rowIndices;
  }
  
  public function setTableRowStyle(TableRowStyle $tableRowStyle)
  {
    $this->tableRowStyle = $tableRowStyle;
  }
  
  public function getTableRowStyle()
  {
    return $this->tableRowStyle;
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


class_alias(UpdateTableRowStyleRequest::class, 'Google_Service_Docs_UpdateTableRowStyleRequest');
