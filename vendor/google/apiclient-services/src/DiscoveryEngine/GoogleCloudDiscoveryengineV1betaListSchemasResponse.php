<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaListSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'schemas';
  
  public $nextPageToken;
  protected $schemasType = GoogleCloudDiscoveryengineV1betaSchema::class;
  protected $schemasDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSchemas($schemas)
  {
    $this->schemas = $schemas;
  }
  
  public function getSchemas()
  {
    return $this->schemas;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaListSchemasResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaListSchemasResponse');
