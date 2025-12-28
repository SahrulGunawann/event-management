<?php


namespace Google\Service\DisplayVideo;

class DoubleVerifyAppStarRating extends \Google\Model
{
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_UNSPECIFIED = 'APP_STAR_RATE_UNSPECIFIED';
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_1_POINT_5_LESS = 'APP_STAR_RATE_1_POINT_5_LESS';
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_2_LESS = 'APP_STAR_RATE_2_LESS';
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_2_POINT_5_LESS = 'APP_STAR_RATE_2_POINT_5_LESS';
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_3_LESS = 'APP_STAR_RATE_3_LESS';
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_3_POINT_5_LESS = 'APP_STAR_RATE_3_POINT_5_LESS';
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_4_LESS = 'APP_STAR_RATE_4_LESS';
  
  public const AVOIDED_STAR_RATING_APP_STAR_RATE_4_POINT_5_LESS = 'APP_STAR_RATE_4_POINT_5_LESS';
  
  public $avoidInsufficientStarRating;
  
  public $avoidedStarRating;

  
  public function setAvoidInsufficientStarRating($avoidInsufficientStarRating)
  {
    $this->avoidInsufficientStarRating = $avoidInsufficientStarRating;
  }
  
  public function getAvoidInsufficientStarRating()
  {
    return $this->avoidInsufficientStarRating;
  }
  
  public function setAvoidedStarRating($avoidedStarRating)
  {
    $this->avoidedStarRating = $avoidedStarRating;
  }
  
  public function getAvoidedStarRating()
  {
    return $this->avoidedStarRating;
  }
}


class_alias(DoubleVerifyAppStarRating::class, 'Google_Service_DisplayVideo_DoubleVerifyAppStarRating');
