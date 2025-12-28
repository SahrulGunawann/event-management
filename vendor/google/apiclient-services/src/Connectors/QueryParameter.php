<?php


namespace Google\Service\Connectors;

class QueryParameter extends \Google\Model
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
  
  public $dataType;
  
  public $value;

  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(QueryParameter::class, 'Google_Service_Connectors_QueryParameter');
