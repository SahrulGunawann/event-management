<?php


namespace Google\Service\Docs;

class UpdateTableColumnPropertiesRequest extends \Google\Collection
{
  protected $collection_key = 'columnIndices';
  
  public $columnIndices;
  
  public $fields;
  protected $tableColumnPropertiesType = TableColumnProperties::class;
  protected $tableColumnPropertiesDataType = '';
  protected $tableStartLocationType = Location::class;
  protected $tableStartLocationDataType = '';

  
  public function setColumnIndices($columnIndices)
  {
    $this->columnIndices = $columnIndices;
  }
  
  public function getColumnIndices()
  {
    return $this->columnIndices;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setTableColumnProperties(TableColumnProperties $tableColumnProperties)
  {
    $this->tableColumnProperties = $tableColumnProperties;
  }
  
  public function getTableColumnProperties()
  {
    return $this->tableColumnProperties;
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


class_alias(UpdateTableColumnPropertiesRequest::class, 'Google_Service_Docs_UpdateTableColumnPropertiesRequest');
