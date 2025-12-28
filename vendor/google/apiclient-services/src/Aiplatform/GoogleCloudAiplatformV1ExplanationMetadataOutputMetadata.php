<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationMetadataOutputMetadata extends \Google\Model
{
  
  public $displayNameMappingKey;
  
  public $indexDisplayNameMapping;
  
  public $outputTensorName;

  
  public function setDisplayNameMappingKey($displayNameMappingKey)
  {
    $this->displayNameMappingKey = $displayNameMappingKey;
  }
  
  public function getDisplayNameMappingKey()
  {
    return $this->displayNameMappingKey;
  }
  
  public function setIndexDisplayNameMapping($indexDisplayNameMapping)
  {
    $this->indexDisplayNameMapping = $indexDisplayNameMapping;
  }
  
  public function getIndexDisplayNameMapping()
  {
    return $this->indexDisplayNameMapping;
  }
  
  public function setOutputTensorName($outputTensorName)
  {
    $this->outputTensorName = $outputTensorName;
  }
  
  public function getOutputTensorName()
  {
    return $this->outputTensorName;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationMetadataOutputMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationMetadataOutputMetadata');
