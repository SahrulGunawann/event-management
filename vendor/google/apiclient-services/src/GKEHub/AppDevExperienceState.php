<?php


namespace Google\Service\GKEHub;

class AppDevExperienceState extends \Google\Model
{
  protected $networkingInstallSucceededType = AppDevExperienceStatus::class;
  protected $networkingInstallSucceededDataType = '';

  
  public function setNetworkingInstallSucceeded(AppDevExperienceStatus $networkingInstallSucceeded)
  {
    $this->networkingInstallSucceeded = $networkingInstallSucceeded;
  }
  
  public function getNetworkingInstallSucceeded()
  {
    return $this->networkingInstallSucceeded;
  }
}


class_alias(AppDevExperienceState::class, 'Google_Service_GKEHub_AppDevExperienceState');
