<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MetadataStoreDataplexConfig extends \Google\Model
{
  
  public $enabledPipelinesLineage;

  
  public function setEnabledPipelinesLineage($enabledPipelinesLineage)
  {
    $this->enabledPipelinesLineage = $enabledPipelinesLineage;
  }
  
  public function getEnabledPipelinesLineage()
  {
    return $this->enabledPipelinesLineage;
  }
}


class_alias(GoogleCloudAiplatformV1MetadataStoreDataplexConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MetadataStoreDataplexConfig');
