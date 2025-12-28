<?php


namespace Google\Service\DisplayVideo;

class DigitalContentLabelTargetingOptionDetails extends \Google\Model
{
  
  public const CONTENT_RATING_TIER_CONTENT_RATING_TIER_UNSPECIFIED = 'CONTENT_RATING_TIER_UNSPECIFIED';
  
  public const CONTENT_RATING_TIER_CONTENT_RATING_TIER_UNRATED = 'CONTENT_RATING_TIER_UNRATED';
  
  public const CONTENT_RATING_TIER_CONTENT_RATING_TIER_GENERAL = 'CONTENT_RATING_TIER_GENERAL';
  
  public const CONTENT_RATING_TIER_CONTENT_RATING_TIER_PARENTAL_GUIDANCE = 'CONTENT_RATING_TIER_PARENTAL_GUIDANCE';
  
  public const CONTENT_RATING_TIER_CONTENT_RATING_TIER_TEENS = 'CONTENT_RATING_TIER_TEENS';
  
  public const CONTENT_RATING_TIER_CONTENT_RATING_TIER_MATURE = 'CONTENT_RATING_TIER_MATURE';
  
  public const CONTENT_RATING_TIER_CONTENT_RATING_TIER_FAMILIES = 'CONTENT_RATING_TIER_FAMILIES';
  
  public $contentRatingTier;

  
  public function setContentRatingTier($contentRatingTier)
  {
    $this->contentRatingTier = $contentRatingTier;
  }
  
  public function getContentRatingTier()
  {
    return $this->contentRatingTier;
  }
}


class_alias(DigitalContentLabelTargetingOptionDetails::class, 'Google_Service_DisplayVideo_DigitalContentLabelTargetingOptionDetails');
