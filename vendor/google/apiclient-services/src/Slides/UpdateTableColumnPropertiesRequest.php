<?php


namespace Google\Service\Slides;

class UpdateTableColumnPropertiesRequest extends \Google\Collection
{
  protected $collection_key = 'columnIndices';
  
  public $columnIndices;
  
  public $fields;
  
  public $objectId;
  protected $tableColumnPropertiesType = TableColumnProperties::class;
  protected $tableColumnPropertiesDataType = '';

  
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
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setTableColumnProperties(TableColumnProperties $tableColumnProperties)
  {
    $this->tableColumnProperties = $tableColumnProperties;
  }
  
  public function getTableColumnProperties()
  {
    return $this->tableColumnProperties;
  }
}


class_alias(UpdateTableColumnPropertiesRequest::class, 'Google_Service_Slides_UpdateTableColumnPropertiesRequest');
