<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1VertexModelSourceInfo extends \Google\Model
{
  
  public const SOURCE_TYPE_MODEL_SOURCE_TYPE_UNSPECIFIED = 'MODEL_SOURCE_TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_AUTOML = 'AUTOML';
  
  public const SOURCE_TYPE_CUSTOM = 'CUSTOM';
  
  public const SOURCE_TYPE_BQML = 'BQML';
  
  public const SOURCE_TYPE_MODEL_GARDEN = 'MODEL_GARDEN';
  
  public const SOURCE_TYPE_GENIE = 'GENIE';
  
  public const SOURCE_TYPE_CUSTOM_TEXT_EMBEDDING = 'CUSTOM_TEXT_EMBEDDING';
  
  public const SOURCE_TYPE_MARKETPLACE = 'MARKETPLACE';
  
  public $copy;
  
  public $sourceType;

  
  public function setCopy($copy)
  {
    $this->copy = $copy;
  }
  
  public function getCopy()
  {
    return $this->copy;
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


class_alias(GoogleCloudDatacatalogV1VertexModelSourceInfo::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1VertexModelSourceInfo');
