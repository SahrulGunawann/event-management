<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListRuntimeActionSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'runtimeActionSchemas';
  
  public $nextPageToken;
  protected $runtimeActionSchemasType = GoogleCloudIntegrationsV1alphaRuntimeActionSchema::class;
  protected $runtimeActionSchemasDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuntimeActionSchemas($runtimeActionSchemas)
  {
    $this->runtimeActionSchemas = $runtimeActionSchemas;
  }
  
  public function getRuntimeActionSchemas()
  {
    return $this->runtimeActionSchemas;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListRuntimeActionSchemasResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListRuntimeActionSchemasResponse');
