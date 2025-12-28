<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCreateCloudFunctionRequest extends \Google\Model
{
  
  public const GCF_API_VERSION_GCF_API_VERSION_UNSPECIFIED = 'GCF_API_VERSION_UNSPECIFIED';
  
  public const GCF_API_VERSION_API_VERSION_V1 = 'API_VERSION_V1';
  
  public const GCF_API_VERSION_API_VERSION_V2 = 'API_VERSION_V2';
  
  public $functionName;
  
  public $functionRegion;
  
  public $gcfApiVersion;
  
  public $projectId;

  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
  }
  
  public function setFunctionRegion($functionRegion)
  {
    $this->functionRegion = $functionRegion;
  }
  
  public function getFunctionRegion()
  {
    return $this->functionRegion;
  }
  
  public function setGcfApiVersion($gcfApiVersion)
  {
    $this->gcfApiVersion = $gcfApiVersion;
  }
  
  public function getGcfApiVersion()
  {
    return $this->gcfApiVersion;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCreateCloudFunctionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCreateCloudFunctionRequest');
