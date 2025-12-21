<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureNoiseSigmaNoiseSigmaForFeature extends \Google\Model
{
  
  public $name;
  
  public $sigma;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSigma($sigma)
  {
    $this->sigma = $sigma;
  }
  
  public function getSigma()
  {
    return $this->sigma;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureNoiseSigmaNoiseSigmaForFeature::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureNoiseSigmaNoiseSigmaForFeature');
