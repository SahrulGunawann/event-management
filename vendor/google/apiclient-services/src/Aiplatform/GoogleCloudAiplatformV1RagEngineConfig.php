<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagEngineConfig extends \Google\Model
{
  
  public $name;
  protected $ragManagedDbConfigType = GoogleCloudAiplatformV1RagManagedDbConfig::class;
  protected $ragManagedDbConfigDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRagManagedDbConfig(GoogleCloudAiplatformV1RagManagedDbConfig $ragManagedDbConfig)
  {
    $this->ragManagedDbConfig = $ragManagedDbConfig;
  }
  
  public function getRagManagedDbConfig()
  {
    return $this->ragManagedDbConfig;
  }
}


class_alias(GoogleCloudAiplatformV1RagEngineConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagEngineConfig');
