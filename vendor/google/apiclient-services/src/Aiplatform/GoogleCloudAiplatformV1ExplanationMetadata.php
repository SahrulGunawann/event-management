<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationMetadata extends \Google\Model
{
  
  public $featureAttributionsSchemaUri;
  protected $inputsType = GoogleCloudAiplatformV1ExplanationMetadataInputMetadata::class;
  protected $inputsDataType = 'map';
  
  public $latentSpaceSource;
  protected $outputsType = GoogleCloudAiplatformV1ExplanationMetadataOutputMetadata::class;
  protected $outputsDataType = 'map';

  
  public function setFeatureAttributionsSchemaUri($featureAttributionsSchemaUri)
  {
    $this->featureAttributionsSchemaUri = $featureAttributionsSchemaUri;
  }
  
  public function getFeatureAttributionsSchemaUri()
  {
    return $this->featureAttributionsSchemaUri;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setLatentSpaceSource($latentSpaceSource)
  {
    $this->latentSpaceSource = $latentSpaceSource;
  }
  
  public function getLatentSpaceSource()
  {
    return $this->latentSpaceSource;
  }
  
  public function setOutputs($outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationMetadata');
