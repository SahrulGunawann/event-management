<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigratableResourceMlEngineModelVersion extends \Google\Model
{
  
  public $endpoint;
  
  public $version;

  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudAiplatformV1MigratableResourceMlEngineModelVersion::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigratableResourceMlEngineModelVersion');
