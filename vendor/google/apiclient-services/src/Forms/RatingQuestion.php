<?php


namespace Google\Service\Forms;

class RatingQuestion extends \Google\Model
{
  
  public const ICON_TYPE_RATING_ICON_TYPE_UNSPECIFIED = 'RATING_ICON_TYPE_UNSPECIFIED';
  
  public const ICON_TYPE_STAR = 'STAR';
  
  public const ICON_TYPE_HEART = 'HEART';
  
  public const ICON_TYPE_THUMB_UP = 'THUMB_UP';
  
  public $iconType;
  
  public $ratingScaleLevel;

  
  public function setIconType($iconType)
  {
    $this->iconType = $iconType;
  }
  
  public function getIconType()
  {
    return $this->iconType;
  }
  
  public function setRatingScaleLevel($ratingScaleLevel)
  {
    $this->ratingScaleLevel = $ratingScaleLevel;
  }
  
  public function getRatingScaleLevel()
  {
    return $this->ratingScaleLevel;
  }
}


class_alias(RatingQuestion::class, 'Google_Service_Forms_RatingQuestion');
