<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecRequest extends \Google\Collection
{
  
  public const FILE_FORMAT_FILE_FORMAT_UNSPECIFIED = 'FILE_FORMAT_UNSPECIFIED';
  
  public const FILE_FORMAT_JSON = 'JSON';
  
  public const FILE_FORMAT_YAML = 'YAML';
  protected $collection_key = 'apiTriggerResources';
  protected $apiTriggerResourcesType = GoogleCloudIntegrationsV1alphaApiTriggerResource::class;
  protected $apiTriggerResourcesDataType = 'array';
  
  public $fileFormat;

  
  public function setApiTriggerResources($apiTriggerResources)
  {
    $this->apiTriggerResources = $apiTriggerResources;
  }
  
  public function getApiTriggerResources()
  {
    return $this->apiTriggerResources;
  }
  
  public function setFileFormat($fileFormat)
  {
    $this->fileFormat = $fileFormat;
  }
  
  public function getFileFormat()
  {
    return $this->fileFormat;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecRequest');
