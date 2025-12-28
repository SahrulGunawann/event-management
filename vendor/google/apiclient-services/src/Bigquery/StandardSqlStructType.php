<?php


namespace Google\Service\Bigquery;

class StandardSqlStructType extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = StandardSqlField::class;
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


class_alias(StandardSqlStructType::class, 'Google_Service_Bigquery_StandardSqlStructType');
