<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BlurBaselineConfig extends \Google\Model
{
  
  public $maxBlurSigma;

  
  public function setMaxBlurSigma($maxBlurSigma)
  {
    $this->maxBlurSigma = $maxBlurSigma;
  }
  
  public function getMaxBlurSigma()
  {
    return $this->maxBlurSigma;
  }
}


class_alias(GoogleCloudAiplatformV1BlurBaselineConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BlurBaselineConfig');
