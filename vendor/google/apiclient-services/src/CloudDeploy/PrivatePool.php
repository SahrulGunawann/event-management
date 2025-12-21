<?php


namespace Google\Service\CloudDeploy;

class PrivatePool extends \Google\Model
{
  
  public $artifactStorage;
  
  public $serviceAccount;
  
  public $workerPool;

  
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
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(PrivatePool::class, 'Google_Service_CloudDeploy_PrivatePool');
