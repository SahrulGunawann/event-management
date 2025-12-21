<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1FieldType extends \Google\Model
{
  protected $enumTypeType = GoogleCloudDatacatalogV1beta1FieldTypeEnumType::class;
  protected $enumTypeDataType = '';
  public $primitiveType;

  
  public function setEnumType(GoogleCloudDatacatalogV1beta1FieldTypeEnumType $enumType)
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


class_alias(GoogleCloudDatacatalogV1beta1FieldType::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1FieldType');
