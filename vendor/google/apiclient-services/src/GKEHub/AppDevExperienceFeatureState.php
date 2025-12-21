<?php


namespace Google\Service\GKEHub;

class AppDevExperienceFeatureState extends \Google\Model
{
  protected $networkingInstallSucceededType = Status::class;
  protected $networkingInstallSucceededDataType = '';

  
  public function setNetworkingInstallSucceeded(Status $networkingInstallSucceeded)
  {
    $this->networkingInstallSucceeded = $networkingInstallSucceeded;
  }
  
  public function getNetworkingInstallSucceeded()
  {
    return $this->networkingInstallSucceeded;
  }
}


class_alias(AppDevExperienceFeatureState::class, 'Google_Service_GKEHub_AppDevExperienceFeatureState');
