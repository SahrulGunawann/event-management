<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecasting extends \Google\Model
{
  protected $inputsType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecastingInputs::class;
  protected $inputsDataType = '';
  protected $metadataType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecastingMetadata::class;
  protected $metadataDataType = '';

  
  public function setInputs(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecastingInputs $inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setMetadata(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecastingMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecasting::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecasting');
