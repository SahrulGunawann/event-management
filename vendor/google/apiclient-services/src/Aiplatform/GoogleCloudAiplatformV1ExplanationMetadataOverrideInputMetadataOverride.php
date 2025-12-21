<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationMetadataOverrideInputMetadataOverride extends \Google\Collection
{
  protected $collection_key = 'inputBaselines';
  
  public $inputBaselines;

  
  public function setInputBaselines($inputBaselines)
  {
    $this->inputBaselines = $inputBaselines;
  }
  
  public function getInputBaselines()
  {
    return $this->inputBaselines;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationMetadataOverrideInputMetadataOverride::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationMetadataOverrideInputMetadataOverride');
