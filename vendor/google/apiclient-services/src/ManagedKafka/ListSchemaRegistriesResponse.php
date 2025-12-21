<?php


namespace Google\Service\ManagedKafka;

class ListSchemaRegistriesResponse extends \Google\Collection
{
  protected $collection_key = 'schemaRegistries';
  protected $schemaRegistriesType = SchemaRegistry::class;
  protected $schemaRegistriesDataType = 'array';

  
  public function setSchemaRegistries($schemaRegistries)
  {
    $this->schemaRegistries = $schemaRegistries;
  }
  
  public function getSchemaRegistries()
  {
    return $this->schemaRegistries;
  }
}


class_alias(ListSchemaRegistriesResponse::class, 'Google_Service_ManagedKafka_ListSchemaRegistriesResponse');
