<?php


namespace Google\Service\Connectors;

class Field extends \Google\Model
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_INT = 'INT';
  
  public const DATA_TYPE_SMALLINT = 'SMALLINT';
  
  public const DATA_TYPE_DOUBLE = 'DOUBLE';
  
  public const DATA_TYPE_DATE = 'DATE';
  
  public const DATA_TYPE_DATETIME = 'DATETIME';
  
  public const DATA_TYPE_TIME = 'TIME';
  
  public const DATA_TYPE_STRING = 'STRING';
  
  public const DATA_TYPE_LONG = 'LONG';
  
  public const DATA_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const DATA_TYPE_DECIMAL = 'DECIMAL';
  
  public const DATA_TYPE_UUID = 'UUID';
  
  public const DATA_TYPE_BLOB = 'BLOB';
  
  public const DATA_TYPE_BIT = 'BIT';
  
  public const DATA_TYPE_TINYINT = 'TINYINT';
  
  public const DATA_TYPE_INTEGER = 'INTEGER';
  
  public const DATA_TYPE_BIGINT = 'BIGINT';
  
  public const DATA_TYPE_FLOAT = 'FLOAT';
  
  public const DATA_TYPE_REAL = 'REAL';
  
  public const DATA_TYPE_NUMERIC = 'NUMERIC';
  
  public const DATA_TYPE_CHAR = 'CHAR';
  
  public const DATA_TYPE_VARCHAR = 'VARCHAR';
  
  public const DATA_TYPE_LONGVARCHAR = 'LONGVARCHAR';
  
  public const DATA_TYPE_TIMESTAMP = 'TIMESTAMP';
  
  public const DATA_TYPE_NCHAR = 'NCHAR';
  
  public const DATA_TYPE_NVARCHAR = 'NVARCHAR';
  
  public const DATA_TYPE_LONGNVARCHAR = 'LONGNVARCHAR';
  
  public const DATA_TYPE_NULL = 'NULL';
  
  public const DATA_TYPE_OTHER = 'OTHER';
  
  public const DATA_TYPE_JAVA_OBJECT = 'JAVA_OBJECT';
  
  public const DATA_TYPE_DISTINCT = 'DISTINCT';
  
  public const DATA_TYPE_STRUCT = 'STRUCT';
  
  public const DATA_TYPE_ARRAY = 'ARRAY';
  
  public const DATA_TYPE_CLOB = 'CLOB';
  
  public const DATA_TYPE_REF = 'REF';
  
  public const DATA_TYPE_DATALINK = 'DATALINK';
  
  public const DATA_TYPE_ROWID = 'ROWID';
  
  public const DATA_TYPE_BINARY = 'BINARY';
  
  public const DATA_TYPE_VARBINARY = 'VARBINARY';
  
  public const DATA_TYPE_LONGVARBINARY = 'LONGVARBINARY';
  
  public const DATA_TYPE_NCLOB = 'NCLOB';
  
  public const DATA_TYPE_SQLXML = 'SQLXML';
  
  public const DATA_TYPE_REF_CURSOR = 'REF_CURSOR';
  
  public const DATA_TYPE_TIME_WITH_TIMEZONE = 'TIME_WITH_TIMEZONE';
  
  public const DATA_TYPE_TIMESTAMP_WITH_TIMEZONE = 'TIMESTAMP_WITH_TIMEZONE';
  
  public $additionalDetails;
  
  public $dataType;
  
  public $defaultValue;
  
  public $description;
  protected $jsonSchemaType = JsonSchema::class;
  protected $jsonSchemaDataType = '';
  
  public $key;
  
  public $name;
  
  public $nullable;
  protected $referenceType = Reference::class;
  protected $referenceDataType = '';

  
  public function setAdditionalDetails($additionalDetails)
  {
    $this->additionalDetails = $additionalDetails;
  }
  
  public function getAdditionalDetails()
  {
    return $this->additionalDetails;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setJsonSchema(JsonSchema $jsonSchema)
  {
    $this->jsonSchema = $jsonSchema;
  }
  
  public function getJsonSchema()
  {
    return $this->jsonSchema;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNullable($nullable)
  {
    $this->nullable = $nullable;
  }
  
  public function getNullable()
  {
    return $this->nullable;
  }
  
  public function setReference(Reference $reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(Field::class, 'Google_Service_Connectors_Field');
