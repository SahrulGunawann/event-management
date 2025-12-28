<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationMetadataInputMetadataFeatureValueDomain extends \Google\Model
{
  
  public $maxValue;
  
  public $minValue;
  
  public $originalMean;
  
  public $originalStddev;

  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setOriginalMean($originalMean)
  {
    $this->originalMean = $originalMean;
  }
  
  public function getOriginalMean()
  {
    return $this->originalMean;
  }
  
  public function setOriginalStddev($originalStddev)
  {
    $this->originalStddev = $originalStddev;
  }
  
  public function getOriginalStddev()
  {
    return $this->originalStddev;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationMetadataInputMetadataFeatureValueDomain::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationMetadataInputMetadataFeatureValueDomain');
