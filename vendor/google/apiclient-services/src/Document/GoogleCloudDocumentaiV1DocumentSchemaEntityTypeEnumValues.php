<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentSchemaEntityTypeEnumValues extends \Google\Collection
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


class_alias(GoogleCloudDocumentaiV1DocumentSchemaEntityTypeEnumValues::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentSchemaEntityTypeEnumValues');
