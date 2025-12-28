<?php


namespace Google\Service\CloudDeploy;

class DefaultPool extends \Google\Model
{
  
  public $artifactStorage;
  
  public $serviceAccount;

  
  public function setArtifactStorage($artifactStorage)
  {
    $this->artifactStorage = $artifactStorage;
  }
  
  public function getArtifactStorage()
  {
    return $this->artifactStorage;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(DefaultPool::class, 'Google_Service_CloudDeploy_DefaultPool');
