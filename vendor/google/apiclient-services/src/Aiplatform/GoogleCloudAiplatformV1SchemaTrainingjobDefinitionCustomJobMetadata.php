<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomJobMetadata extends \Google\Model
{
  
  public $backingCustomJob;

  
  public function setBackingCustomJob($backingCustomJob)
  {
    $this->backingCustomJob = $backingCustomJob;
  }
  
  public function getBackingCustomJob()
  {
    return $this->backingCustomJob;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomJobMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomJobMetadata');
