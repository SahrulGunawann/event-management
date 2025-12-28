<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SmoothGradConfig extends \Google\Model
{
  protected $featureNoiseSigmaType = GoogleCloudAiplatformV1FeatureNoiseSigma::class;
  protected $featureNoiseSigmaDataType = '';
  
  public $noiseSigma;
  
  public $noisySampleCount;

  
  public function setFeatureNoiseSigma(GoogleCloudAiplatformV1FeatureNoiseSigma $featureNoiseSigma)
  {
    $this->featureNoiseSigma = $featureNoiseSigma;
  }
  
  public function getFeatureNoiseSigma()
  {
    return $this->featureNoiseSigma;
  }
  
  public function setNoiseSigma($noiseSigma)
  {
    $this->noiseSigma = $noiseSigma;
  }
  
  public function getNoiseSigma()
  {
    return $this->noiseSigma;
  }
  
  public function setNoisySampleCount($noisySampleCount)
  {
    $this->noisySampleCount = $noisySampleCount;
  }
  
  public function getNoisySampleCount()
  {
    return $this->noisySampleCount;
  }
}


class_alias(GoogleCloudAiplatformV1SmoothGradConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SmoothGradConfig');
