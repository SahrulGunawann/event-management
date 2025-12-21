<?php


namespace Google\Service\Connectors;

class JsonSchema extends \Google\Collection
{
  
  public const JDBC_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const JDBC_TYPE_INT = 'INT';
  
  public const JDBC_TYPE_SMALLINT = 'SMALLINT';
  
  public const JDBC_TYPE_DOUBLE = 'DOUBLE';
  
  public const JDBC_TYPE_DATE = 'DATE';
  
  public const JDBC_TYPE_DATETIME = 'DATETIME';
  
  public const JDBC_TYPE_TIME = 'TIME';
  
  public const JDBC_TYPE_STRING = 'STRING';
  
  public const JDBC_TYPE_LONG = 'LONG';
  
  public const JDBC_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const JDBC_TYPE_DECIMAL = 'DECIMAL';
  
  public const JDBC_TYPE_UUID = 'UUID';
  
  public const JDBC_TYPE_BLOB = 'BLOB';
  
  public const JDBC_TYPE_BIT = 'BIT';
  
  public const JDBC_TYPE_TINYINT = 'TINYINT';
  
  public const JDBC_TYPE_INTEGER = 'INTEGER';
  
  public const JDBC_TYPE_BIGINT = 'BIGINT';
  
  public const JDBC_TYPE_FLOAT = 'FLOAT';
  
  public const JDBC_TYPE_REAL = 'REAL';
  
  public const JDBC_TYPE_NUMERIC = 'NUMERIC';
  
  public const JDBC_TYPE_CHAR = 'CHAR';
  
  public const JDBC_TYPE_VARCHAR = 'VARCHAR';
  
  public const JDBC_TYPE_LONGVARCHAR = 'LONGVARCHAR';
  
  public const JDBC_TYPE_TIMESTAMP = 'TIMESTAMP';
  
  public const JDBC_TYPE_NCHAR = 'NCHAR';
  
  public const JDBC_TYPE_NVARCHAR = 'NVARCHAR';
  
  public const JDBC_TYPE_LONGNVARCHAR = 'LONGNVARCHAR';
  
  public const JDBC_TYPE_NULL = 'NULL';
  
  public const JDBC_TYPE_OTHER = 'OTHER';
  
  public const JDBC_TYPE_JAVA_OBJECT = 'JAVA_OBJECT';
  
  public const JDBC_TYPE_DISTINCT = 'DISTINCT';
  
  public const JDBC_TYPE_STRUCT = 'STRUCT';
  
  public const JDBC_TYPE_ARRAY = 'ARRAY';
  
  public const JDBC_TYPE_CLOB = 'CLOB';
  
  public const JDBC_TYPE_REF = 'REF';
  
  public const JDBC_TYPE_DATALINK = 'DATALINK';
  
  public const JDBC_TYPE_ROWID = 'ROWID';
  
  public const JDBC_TYPE_BINARY = 'BINARY';
  
  public const JDBC_TYPE_VARBINARY = 'VARBINARY';
  
  public const JDBC_TYPE_LONGVARBINARY = 'LONGVARBINARY';
  
  public const JDBC_TYPE_NCLOB = 'NCLOB';
  
  public const JDBC_TYPE_SQLXML = 'SQLXML';
  
  public const JDBC_TYPE_REF_CURSOR = 'REF_CURSOR';
  
  public const JDBC_TYPE_TIME_WITH_TIMEZONE = 'TIME_WITH_TIMEZONE';
  
  public const JDBC_TYPE_TIMESTAMP_WITH_TIMEZONE = 'TIMESTAMP_WITH_TIMEZONE';
  protected $collection_key = 'type';
  
  public $additionalDetails;
  
  public $default;
  
  public $description;
  
  public $enum;
  
  public $format;
  protected $itemsType = JsonSchema::class;
  protected $itemsDataType = '';
  
  public $jdbcType;
  protected $propertiesType = JsonSchema::class;
  protected $propertiesDataType = 'map';
  
  public $required;
  
  public $type;

  
  public function setAdditionalDetails($additionalDetails)
  {
    $this->additionalDetails = $additionalDetails;
  }
  
  public function getAdditionalDetails()
  {
    return $this->additionalDetails;
  }
  
  public function setDefault($default)
  {
    $this->default = $default;
  }
  
  public function getDefault()
  {
    return $this->default;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnum($enum)
  {
    $this->enum = $enum;
  }
  
  public function getEnum()
  {
    return $this->enum;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setItems(JsonSchema $items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setJdbcType($jdbcType)
  {
    $this->jdbcType = $jdbcType;
  }
  
  public function getJdbcType()
  {
    return $this->jdbcType;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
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


class_alias(JsonSchema::class, 'Google_Service_Connectors_JsonSchema');
