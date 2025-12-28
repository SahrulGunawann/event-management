<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3DatasetDocumentWarehouseConfig extends \Google\Model
{
  
  public $collection;
  
  public $schema;

  
  public function setCollection($collection)
  {
    $this->collection = $collection;
  }
  
  public function getCollection()
  {
    return $this->collection;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3DatasetDocumentWarehouseConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3DatasetDocumentWarehouseConfig');
