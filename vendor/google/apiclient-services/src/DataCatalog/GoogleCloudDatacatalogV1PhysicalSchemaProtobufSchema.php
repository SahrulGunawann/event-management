<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1PhysicalSchemaProtobufSchema extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDatacatalogV1PhysicalSchemaProtobufSchema::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1PhysicalSchemaProtobufSchema');
