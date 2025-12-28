<?php


namespace Google\Service\GKEHub;

class ConfigManagementGitConfig extends \Google\Model
{
  
  public $gcpServiceAccountEmail;
  
  public $httpsProxy;
  
  public $policyDir;
  
  public $secretType;
  
  public $syncBranch;
  
  public $syncRepo;
  
  public $syncRev;
  
  public $syncWaitSecs;

  
  public function setGcpServiceAccountEmail($gcpServiceAccountEmail)
  {
    $this->gcpServiceAccountEmail = $gcpServiceAccountEmail;
  }
  
  public function getGcpServiceAccountEmail()
  {
    return $this->gcpServiceAccountEmail;
  }
  
  public function setHttpsProxy($httpsProxy)
  {
    $this->httpsProxy = $httpsProxy;
  }
  
  public function getHttpsProxy()
  {
    return $this->httpsProxy;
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
  
  public function setSyncBranch($syncBranch)
  {
    $this->syncBranch = $syncBranch;
  }
  
  public function getSyncBranch()
  {
    return $this->syncBranch;
  }
  
  public function setSyncRepo($syncRepo)
  {
    $this->syncRepo = $syncRepo;
  }
  
  public function getSyncRepo()
  {
    return $this->syncRepo;
  }
  
  public function setSyncRev($syncRev)
  {
    $this->syncRev = $syncRev;
  }
  
  public function getSyncRev()
  {
    return $this->syncRev;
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


class_alias(ConfigManagementGitConfig::class, 'Google_Service_GKEHub_ConfigManagementGitConfig');
