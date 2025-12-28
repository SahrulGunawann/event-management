<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1FieldTypeEnumType extends \Google\Collection
{
  protected $collection_key = 'allowedValues';
  protected $allowedValuesType = GoogleCloudDatacatalogV1beta1FieldTypeEnumTypeEnumValue::class;
  protected $allowedValuesDataType = 'array';

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1FieldTypeEnumType::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1FieldTypeEnumType');
