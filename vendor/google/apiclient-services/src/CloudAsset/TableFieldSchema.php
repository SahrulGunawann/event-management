<?php


namespace Google\Service\CloudAsset;

class TableFieldSchema extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $field;
  protected $fieldsType = TableFieldSchema::class;
  protected $fieldsDataType = 'array';
  
  public $mode;
  
  public $type;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(TableFieldSchema::class, 'Google_Service_CloudAsset_TableFieldSchema');
