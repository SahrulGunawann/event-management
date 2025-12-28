<?php


namespace Google\Service\Logging;

class TableSchema extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = TableFieldSchema::class;
  protected $fieldsDataType = 'array';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(TableSchema::class, 'Google_Service_Logging_TableSchema');
