<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SchemaPartitionField extends \Google\Model
{
  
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
  
  public $name;
  
  public $type;

  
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


class_alias(GoogleCloudDataplexV1SchemaPartitionField::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SchemaPartitionField');
