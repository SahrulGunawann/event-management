<?php


namespace Google\Service\Container;

class PodAutoscaling extends \Google\Model
{
  
  public const HPA_PROFILE_HPA_PROFILE_UNSPECIFIED = 'HPA_PROFILE_UNSPECIFIED';
  
  public const HPA_PROFILE_NONE = 'NONE';
  
  public const HPA_PROFILE_PERFORMANCE = 'PERFORMANCE';
  
  public $hpaProfile;

  
  public function setHpaProfile($hpaProfile)
  {
    $this->hpaProfile = $hpaProfile;
  }
  
  public function getHpaProfile()
  {
    return $this->hpaProfile;
  }
}


class_alias(PodAutoscaling::class, 'Google_Service_Container_PodAutoscaling');
