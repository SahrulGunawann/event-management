<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomTask extends \Google\Model
{
  protected $inputsType = GoogleCloudAiplatformV1CustomJobSpec::class;
  protected $inputsDataType = '';
  protected $metadataType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomJobMetadata::class;
  protected $metadataDataType = '';

  
  public function setInputs(GoogleCloudAiplatformV1CustomJobSpec $inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setMetadata(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomJobMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomTask::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionCustomTask');
