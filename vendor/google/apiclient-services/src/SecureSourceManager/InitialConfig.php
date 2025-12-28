<?php


namespace Google\Service\SecureSourceManager;

class InitialConfig extends \Google\Collection
{
  protected $collection_key = 'gitignores';
  
  public $defaultBranch;
  
  public $gitignores;
  
  public $license;
  
  public $readme;

  
  public function setDefaultBranch($defaultBranch)
  {
    $this->defaultBranch = $defaultBranch;
  }
  
  public function getDefaultBranch()
  {
    return $this->defaultBranch;
  }
  
  public function setGitignores($gitignores)
  {
    $this->gitignores = $gitignores;
  }
  
  public function getGitignores()
  {
    return $this->gitignores;
  }
  
  public function setLicense($license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
  
  public function setReadme($readme)
  {
    $this->readme = $readme;
  }
  
  public function getReadme()
  {
    return $this->readme;
  }
}


class_alias(InitialConfig::class, 'Google_Service_SecureSourceManager_InitialConfig');
