<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3DocumentSchemaEntityTypeEnumValues extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3DocumentSchemaEntityTypeEnumValues::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3DocumentSchemaEntityTypeEnumValues');
