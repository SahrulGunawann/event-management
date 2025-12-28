<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1Origin extends \Google\Model
{
  
  public const SOURCE_TYPE_SOURCE_TYPE_UNSPECIFIED = 'SOURCE_TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_CUSTOM = 'CUSTOM';
  
  public const SOURCE_TYPE_BIGQUERY = 'BIGQUERY';
  
  public const SOURCE_TYPE_DATA_FUSION = 'DATA_FUSION';
  
  public const SOURCE_TYPE_COMPOSER = 'COMPOSER';
  
  public const SOURCE_TYPE_LOOKER_STUDIO = 'LOOKER_STUDIO';
  
  public const SOURCE_TYPE_DATAPROC = 'DATAPROC';
  
  public const SOURCE_TYPE_VERTEX_AI = 'VERTEX_AI';
  
  public $name;
  
  public $sourceType;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1Origin::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1Origin');
