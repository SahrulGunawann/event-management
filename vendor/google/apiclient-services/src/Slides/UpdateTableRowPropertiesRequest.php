<?php


namespace Google\Service\Slides;

class UpdateTableRowPropertiesRequest extends \Google\Collection
{
  protected $collection_key = 'rowIndices';
  
  public $fields;
  
  public $objectId;
  
  public $rowIndices;
  protected $tableRowPropertiesType = TableRowProperties::class;
  protected $tableRowPropertiesDataType = '';

  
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
  
  public function setRowIndices($rowIndices)
  {
    $this->rowIndices = $rowIndices;
  }
  
  public function getRowIndices()
  {
    return $this->rowIndices;
  }
  
  public function setTableRowProperties(TableRowProperties $tableRowProperties)
  {
    $this->tableRowProperties = $tableRowProperties;
  }
  
  public function getTableRowProperties()
  {
    return $this->tableRowProperties;
  }
}


class_alias(UpdateTableRowPropertiesRequest::class, 'Google_Service_Slides_UpdateTableRowPropertiesRequest');
