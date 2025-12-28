<?php


namespace Google\Service\GKEHub;

class LocalControllerState extends \Google\Model
{
  
  public $description;
  
  public $installationState;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setInstallationState($installationState)
  {
    $this->installationState = $installationState;
  }
  
  public function getInstallationState()
  {
    return $this->installationState;
  }
}


class_alias(LocalControllerState::class, 'Google_Service_GKEHub_LocalControllerState');
