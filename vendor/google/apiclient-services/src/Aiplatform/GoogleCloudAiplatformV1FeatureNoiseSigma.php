<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureNoiseSigma extends \Google\Collection
{
  protected $collection_key = 'noiseSigma';
  protected $noiseSigmaType = GoogleCloudAiplatformV1FeatureNoiseSigmaNoiseSigmaForFeature::class;
  protected $noiseSigmaDataType = 'array';

  
  public function setNoiseSigma($noiseSigma)
  {
    $this->noiseSigma = $noiseSigma;
  }
  
  public function getNoiseSigma()
  {
    return $this->noiseSigma;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureNoiseSigma::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureNoiseSigma');
