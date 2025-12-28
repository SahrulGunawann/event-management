<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BigtableOptionsBigtableColumnFamily extends \Google\Collection
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_TEXT = 'TEXT';
  
  public const ENCODING_BINARY = 'BINARY';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_NUMBER = 'NUMBER';
  
  public const TYPE_INTEGER = 'INTEGER';
  
  public const TYPE_VAR_INTEGER = 'VAR_INTEGER';
  
  public const TYPE_BIG_NUMERIC = 'BIG_NUMERIC';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_JSON = 'JSON';
  protected $collection_key = 'columns';
  protected $columnsType = GoogleCloudDiscoveryengineV1BigtableOptionsBigtableColumn::class;
  protected $columnsDataType = 'array';
  
  public $encoding;
  
  public $fieldName;
  
  public $type;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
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


class_alias(GoogleCloudDiscoveryengineV1BigtableOptionsBigtableColumnFamily::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BigtableOptionsBigtableColumnFamily');
