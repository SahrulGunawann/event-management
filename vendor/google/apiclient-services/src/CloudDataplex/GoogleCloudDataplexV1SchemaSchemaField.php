<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SchemaSchemaField extends \Google\Collection
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_REQUIRED = 'REQUIRED';
  
  public const MODE_NULLABLE = 'NULLABLE';
  
  public const MODE_REPEATED = 'REPEATED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_BYTE = 'BYTE';
  
  public const TYPE_INT16 = 'INT16';
  
  public const TYPE_INT32 = 'INT32';
  
  public const TYPE_INT64 = 'INT64';
  
  public const TYPE_FLOAT = 'FLOAT';
  
  public const TYPE_DOUBLE = 'DOUBLE';
  
  public const TYPE_DECIMAL = 'DECIMAL';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_BINARY = 'BINARY';
  
  public const TYPE_TIMESTAMP = 'TIMESTAMP';
  
  public const TYPE_DATE = 'DATE';
  
  public const TYPE_TIME = 'TIME';
  
  public const TYPE_RECORD = 'RECORD';
  
  public const TYPE_NULL = 'NULL';
  protected $collection_key = 'fields';
  
  public $description;
  protected $fieldsType = GoogleCloudDataplexV1SchemaSchemaField::class;
  protected $fieldsDataType = 'array';
  
  public $mode;
  
  public $name;
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleCloudDataplexV1SchemaSchemaField::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SchemaSchemaField');
