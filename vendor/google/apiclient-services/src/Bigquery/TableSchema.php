<?php


namespace Google\Service\Bigquery;

class TableSchema extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = TableFieldSchema::class;
  protected $fieldsDataType = 'array';
  protected $foreignTypeInfoType = ForeignTypeInfo::class;
  protected $foreignTypeInfoDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setForeignTypeInfo(ForeignTypeInfo $foreignTypeInfo)
  {
    $this->foreignTypeInfo = $foreignTypeInfo;
  }
  
  public function getForeignTypeInfo()
  {
    return $this->foreignTypeInfo;
  }
}


class_alias(TableSchema::class, 'Google_Service_Bigquery_TableSchema');
