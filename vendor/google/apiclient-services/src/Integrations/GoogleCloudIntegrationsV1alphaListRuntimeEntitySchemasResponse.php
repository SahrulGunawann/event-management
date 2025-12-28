<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListRuntimeEntitySchemasResponse extends \Google\Collection
{
  protected $collection_key = 'runtimeEntitySchemas';
  
  public $nextPageToken;
  protected $runtimeEntitySchemasType = GoogleCloudIntegrationsV1alphaRuntimeEntitySchema::class;
  protected $runtimeEntitySchemasDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuntimeEntitySchemas($runtimeEntitySchemas)
  {
    $this->runtimeEntitySchemas = $runtimeEntitySchemas;
  }
  
  public function getRuntimeEntitySchemas()
  {
    return $this->runtimeEntitySchemas;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListRuntimeEntitySchemasResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListRuntimeEntitySchemasResponse');
