<?php


namespace Google\Service\Walletobjects;

class SecurityAnimation extends \Google\Model
{
  public const ANIMATION_TYPE_ANIMATION_UNSPECIFIED = 'ANIMATION_UNSPECIFIED';
  
  public const ANIMATION_TYPE_FOIL_SHIMMER = 'FOIL_SHIMMER';
  
  public const ANIMATION_TYPE_foilShimmer = 'foilShimmer';
  
  public $animationType;

  
  public function setAnimationType($animationType)
  {
    $this->animationType = $animationType;
  }
  
  public function getAnimationType()
  {
    return $this->animationType;
  }
}


class_alias(SecurityAnimation::class, 'Google_Service_Walletobjects_SecurityAnimation');
