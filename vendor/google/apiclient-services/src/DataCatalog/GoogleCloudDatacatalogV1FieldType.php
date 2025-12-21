<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1FieldType extends \Google\Model
{
  
  public const PRIMITIVE_TYPE_PRIMITIVE_TYPE_UNSPECIFIED = 'PRIMITIVE_TYPE_UNSPECIFIED';
  
  public const PRIMITIVE_TYPE_DOUBLE = 'DOUBLE';
  
  public const PRIMITIVE_TYPE_STRING = 'STRING';
  
  public const PRIMITIVE_TYPE_BOOL = 'BOOL';
  
  public const PRIMITIVE_TYPE_TIMESTAMP = 'TIMESTAMP';
  
  public const PRIMITIVE_TYPE_RICHTEXT = 'RICHTEXT';
  protected $enumTypeType = GoogleCloudDatacatalogV1FieldTypeEnumType::class;
  protected $enumTypeDataType = '';
  
  public $primitiveType;

  
  public function setEnumType(GoogleCloudDatacatalogV1FieldTypeEnumType $enumType)
  {
    $this->enumType = $enumType;
  }
  
  public function getEnumType()
  {
    return $this->enumType;
  }
  
  public function setPrimitiveType($primitiveType)
  {
    $this->primitiveType = $primitiveType;
  }
  
  public function getPrimitiveType()
  {
    return $this->primitiveType;
  }
}


class_alias(GoogleCloudDatacatalogV1FieldType::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1FieldType');
