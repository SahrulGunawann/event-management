<?php


namespace Google\Service\MyBusinessVerifications;

class ComplyWithGuidelines extends \Google\Model
{
  
  public const RECOMMENDATION_REASON_RECOMMENDATION_REASON_UNSPECIFIED = 'RECOMMENDATION_REASON_UNSPECIFIED';
  
  public const RECOMMENDATION_REASON_BUSINESS_LOCATION_SUSPENDED = 'BUSINESS_LOCATION_SUSPENDED';
  
  public const RECOMMENDATION_REASON_BUSINESS_LOCATION_DISABLED = 'BUSINESS_LOCATION_DISABLED';
  
  public $recommendationReason;

  
  public function setRecommendationReason($recommendationReason)
  {
    $this->recommendationReason = $recommendationReason;
  }
  
  public function getRecommendationReason()
  {
    return $this->recommendationReason;
  }
}


class_alias(ComplyWithGuidelines::class, 'Google_Service_MyBusinessVerifications_ComplyWithGuidelines');
