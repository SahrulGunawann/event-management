<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineTemplateMetadata extends \Google\Model
{
  
  public $version;

  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineTemplateMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineTemplateMetadata');
