<?php


namespace Google\Service\GameServices;

class KubernetesClusterState extends \Google\Model
{
  
  public $agonesVersionInstalled;
  
  public $agonesVersionTargeted;
  
  public $installationState;
  
  public $kubernetesVersionInstalled;
  
  public $provider;
  
  public $versionInstalledErrorMessage;

  
  public function setAgonesVersionInstalled($agonesVersionInstalled)
  {
    $this->agonesVersionInstalled = $agonesVersionInstalled;
  }
  
  public function getAgonesVersionInstalled()
  {
    return $this->agonesVersionInstalled;
  }
  
  public function setAgonesVersionTargeted($agonesVersionTargeted)
  {
    $this->agonesVersionTargeted = $agonesVersionTargeted;
  }
  
  public function getAgonesVersionTargeted()
  {
    return $this->agonesVersionTargeted;
  }
  
  public function setInstallationState($installationState)
  {
    $this->installationState = $installationState;
  }
  
  public function getInstallationState()
  {
    return $this->installationState;
  }
  
  public function setKubernetesVersionInstalled($kubernetesVersionInstalled)
  {
    $this->kubernetesVersionInstalled = $kubernetesVersionInstalled;
  }
  
  public function getKubernetesVersionInstalled()
  {
    return $this->kubernetesVersionInstalled;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setVersionInstalledErrorMessage($versionInstalledErrorMessage)
  {
    $this->versionInstalledErrorMessage = $versionInstalledErrorMessage;
  }
  
  public function getVersionInstalledErrorMessage()
  {
    return $this->versionInstalledErrorMessage;
  }
}


class_alias(KubernetesClusterState::class, 'Google_Service_GameServices_KubernetesClusterState');
