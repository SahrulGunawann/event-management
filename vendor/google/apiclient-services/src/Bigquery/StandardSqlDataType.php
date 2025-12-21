<?php


namespace Google\Service\Bigquery;

class StandardSqlDataType extends \Google\Model
{
  
  public const TYPE_KIND_TYPE_KIND_UNSPECIFIED = 'TYPE_KIND_UNSPECIFIED';
  
  public const TYPE_KIND_INT64 = 'INT64';
  
  public const TYPE_KIND_BOOL = 'BOOL';
  
  public const TYPE_KIND_FLOAT64 = 'FLOAT64';
  
  public const TYPE_KIND_STRING = 'STRING';
  
  public const TYPE_KIND_BYTES = 'BYTES';
  
  public const TYPE_KIND_TIMESTAMP = 'TIMESTAMP';
  
  public const TYPE_KIND_DATE = 'DATE';
  
  public const TYPE_KIND_TIME = 'TIME';
  
  public const TYPE_KIND_DATETIME = 'DATETIME';
  
  public const TYPE_KIND_INTERVAL = 'INTERVAL';
  
  public const TYPE_KIND_GEOGRAPHY = 'GEOGRAPHY';
  
  public const TYPE_KIND_NUMERIC = 'NUMERIC';
  
  public const TYPE_KIND_BIGNUMERIC = 'BIGNUMERIC';
  
  public const TYPE_KIND_JSON = 'JSON';
  
  public const TYPE_KIND_ARRAY = 'ARRAY';
  
  public const TYPE_KIND_STRUCT = 'STRUCT';
  
  public const TYPE_KIND_RANGE = 'RANGE';
  protected $arrayElementTypeType = StandardSqlDataType::class;
  protected $arrayElementTypeDataType = '';
  protected $rangeElementTypeType = StandardSqlDataType::class;
  protected $rangeElementTypeDataType = '';
  protected $structTypeType = StandardSqlStructType::class;
  protected $structTypeDataType = '';
  
  public $typeKind;

  
  public function setArrayElementType(StandardSqlDataType $arrayElementType)
  {
    $this->arrayElementType = $arrayElementType;
  }
  
  public function getArrayElementType()
  {
    return $this->arrayElementType;
  }
  
  public function setRangeElementType(StandardSqlDataType $rangeElementType)
  {
    $this->rangeElementType = $rangeElementType;
  }
  
  public function getRangeElementType()
  {
    return $this->rangeElementType;
  }
  
  public function setStructType(StandardSqlStructType $structType)
  {
    $this->structType = $structType;
  }
  
  public function getStructType()
  {
    return $this->structType;
  }
  
  public function setTypeKind($typeKind)
  {
    $this->typeKind = $typeKind;
  }
  
  public function getTypeKind()
  {
    return $this->typeKind;
  }
}


class_alias(StandardSqlDataType::class, 'Google_Service_Bigquery_StandardSqlDataType');
