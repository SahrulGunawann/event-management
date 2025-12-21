<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p1beta1ExplicitContentFrame extends \Google\Model
{
  
  public const PORNOGRAPHY_LIKELIHOOD_LIKELIHOOD_UNSPECIFIED = 'LIKELIHOOD_UNSPECIFIED';
  
  public const PORNOGRAPHY_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const PORNOGRAPHY_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const PORNOGRAPHY_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const PORNOGRAPHY_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const PORNOGRAPHY_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public $pornographyLikelihood;
  
  public $timeOffset;

  
  public function setPornographyLikelihood($pornographyLikelihood)
  {
    $this->pornographyLikelihood = $pornographyLikelihood;
  }
  
  public function getPornographyLikelihood()
  {
    return $this->pornographyLikelihood;
  }
  
  public function setTimeOffset($timeOffset)
  {
    $this->timeOffset = $timeOffset;
  }
  
  public function getTimeOffset()
  {
    return $this->timeOffset;
  }
}


class_alias(GoogleCloudVideointelligenceV1p1beta1ExplicitContentFrame::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p1beta1ExplicitContentFrame');
