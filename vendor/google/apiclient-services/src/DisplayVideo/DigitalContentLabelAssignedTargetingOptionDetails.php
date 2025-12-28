<?php


namespace Google\Service\DisplayVideo;

class DigitalContentLabelAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const EXCLUDED_CONTENT_RATING_TIER_CONTENT_RATING_TIER_UNSPECIFIED = 'CONTENT_RATING_TIER_UNSPECIFIED';
  
  public const EXCLUDED_CONTENT_RATING_TIER_CONTENT_RATING_TIER_UNRATED = 'CONTENT_RATING_TIER_UNRATED';
  
  public const EXCLUDED_CONTENT_RATING_TIER_CONTENT_RATING_TIER_GENERAL = 'CONTENT_RATING_TIER_GENERAL';
  
  public const EXCLUDED_CONTENT_RATING_TIER_CONTENT_RATING_TIER_PARENTAL_GUIDANCE = 'CONTENT_RATING_TIER_PARENTAL_GUIDANCE';
  
  public const EXCLUDED_CONTENT_RATING_TIER_CONTENT_RATING_TIER_TEENS = 'CONTENT_RATING_TIER_TEENS';
  
  public const EXCLUDED_CONTENT_RATING_TIER_CONTENT_RATING_TIER_MATURE = 'CONTENT_RATING_TIER_MATURE';
  
  public const EXCLUDED_CONTENT_RATING_TIER_CONTENT_RATING_TIER_FAMILIES = 'CONTENT_RATING_TIER_FAMILIES';
  
  public $excludedContentRatingTier;

  
  public function setExcludedContentRatingTier($excludedContentRatingTier)
  {
    $this->excludedContentRatingTier = $excludedContentRatingTier;
  }
  
  public function getExcludedContentRatingTier()
  {
    return $this->excludedContentRatingTier;
  }
}


class_alias(DigitalContentLabelAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_DigitalContentLabelAssignedTargetingOptionDetails');
