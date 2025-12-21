<?php


namespace Google\Service\Spanner;

class Type extends \Google\Model
{
  
  public const CODE_TYPE_CODE_UNSPECIFIED = 'TYPE_CODE_UNSPECIFIED';
  
  public const CODE_BOOL = 'BOOL';
  
  public const CODE_INT64 = 'INT64';
  
  public const CODE_FLOAT64 = 'FLOAT64';
  
  public const CODE_FLOAT32 = 'FLOAT32';
  
  public const CODE_TIMESTAMP = 'TIMESTAMP';
  
  public const CODE_DATE = 'DATE';
  
  public const CODE_STRING = 'STRING';
  
  public const CODE_BYTES = 'BYTES';
  
  public const CODE_ARRAY = 'ARRAY';
  
  public const CODE_STRUCT = 'STRUCT';
  
  public const CODE_NUMERIC = 'NUMERIC';
  
  public const CODE_JSON = 'JSON';
  
  public const CODE_PROTO = 'PROTO';
  
  public const CODE_ENUM = 'ENUM';
  
  public const CODE_INTERVAL = 'INTERVAL';
  
  public const CODE_UUID = 'UUID';
  
  public const TYPE_ANNOTATION_TYPE_ANNOTATION_CODE_UNSPECIFIED = 'TYPE_ANNOTATION_CODE_UNSPECIFIED';
  
  public const TYPE_ANNOTATION_PG_NUMERIC = 'PG_NUMERIC';
  
  public const TYPE_ANNOTATION_PG_JSONB = 'PG_JSONB';
  
  public const TYPE_ANNOTATION_PG_OID = 'PG_OID';
  protected $arrayElementTypeType = Type::class;
  protected $arrayElementTypeDataType = '';
  
  public $code;
  
  public $protoTypeFqn;
  protected $structTypeType = StructType::class;
  protected $structTypeDataType = '';
  
  public $typeAnnotation;

  
  public function setArrayElementType(Type $arrayElementType)
  {
    $this->arrayElementType = $arrayElementType;
  }
  
  public function getArrayElementType()
  {
    return $this->arrayElementType;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setProtoTypeFqn($protoTypeFqn)
  {
    $this->protoTypeFqn = $protoTypeFqn;
  }
  
  public function getProtoTypeFqn()
  {
    return $this->protoTypeFqn;
  }
  
  public function setStructType(StructType $structType)
  {
    $this->structType = $structType;
  }
  
  public function getStructType()
  {
    return $this->structType;
  }
  
  public function setTypeAnnotation($typeAnnotation)
  {
    $this->typeAnnotation = $typeAnnotation;
  }
  
  public function getTypeAnnotation()
  {
    return $this->typeAnnotation;
  }
}


class_alias(Type::class, 'Google_Service_Spanner_Type');
