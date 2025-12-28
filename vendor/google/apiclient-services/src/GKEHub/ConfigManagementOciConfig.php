<?php


namespace Google\Service\GKEHub;

class ConfigManagementOciConfig extends \Google\Model
{
  
  public $gcpServiceAccountEmail;
  
  public $policyDir;
  
  public $secretType;
  
  public $syncRepo;
  
  public $syncWaitSecs;

  
  public function setGcpServiceAccountEmail($gcpServiceAccountEmail)
  {
    $this->gcpServiceAccountEmail = $gcpServiceAccountEmail;
  }
  
  public function getGcpServiceAccountEmail()
  {
    return $this->gcpServiceAccountEmail;
  }
  
  public function setPolicyDir($policyDir)
  {
    $this->policyDir = $policyDir;
  }
  
  public function getPolicyDir()
  {
    return $this->policyDir;
  }
  
  public function setSecretType($secretType)
  {
    $this->secretType = $secretType;
  }
  
  public function getSecretType()
  {
    return $this->secretType;
  }
  
  public function setSyncRepo($syncRepo)
  {
    $this->syncRepo = $syncRepo;
  }
  
  public function getSyncRepo()
  {
    return $this->syncRepo;
  }
  
  public function setSyncWaitSecs($syncWaitSecs)
  {
    $this->syncWaitSecs = $syncWaitSecs;
  }
  
  public function getSyncWaitSecs()
  {
    return $this->syncWaitSecs;
  }
}


class_alias(ConfigManagementOciConfig::class, 'Google_Service_GKEHub_ConfigManagementOciConfig');
