<?php


namespace Google\Service\Slides;

class CreateTableRequest extends \Google\Model
{
  
  public $columns;
  protected $elementPropertiesType = PageElementProperties::class;
  protected $elementPropertiesDataType = '';
  
  public $objectId;
  
  public $rows;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setElementProperties(PageElementProperties $elementProperties)
  {
    $this->elementProperties = $elementProperties;
  }
  
  public function getElementProperties()
  {
    return $this->elementProperties;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(CreateTableRequest::class, 'Google_Service_Slides_CreateTableRequest');
