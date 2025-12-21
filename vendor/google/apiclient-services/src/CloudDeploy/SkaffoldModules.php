<?php


namespace Google\Service\CloudDeploy;

class SkaffoldModules extends \Google\Collection
{
  protected $collection_key = 'configs';
  
  public $configs;
  protected $gitType = SkaffoldGitSource::class;
  protected $gitDataType = '';
  protected $googleCloudBuildRepoType = SkaffoldGCBRepoSource::class;
  protected $googleCloudBuildRepoDataType = '';
  protected $googleCloudStorageType = SkaffoldGCSSource::class;
  protected $googleCloudStorageDataType = '';

  
  public function setConfigs($configs)
  {
    $this->configs = $configs;
  }
  
  public function getConfigs()
  {
    return $this->configs;
  }
  
  public function setGit(SkaffoldGitSource $git)
  {
    $this->git = $git;
  }
  
  public function getGit()
  {
    return $this->git;
  }
  
  public function setGoogleCloudBuildRepo(SkaffoldGCBRepoSource $googleCloudBuildRepo)
  {
    $this->googleCloudBuildRepo = $googleCloudBuildRepo;
  }
  
  public function getGoogleCloudBuildRepo()
  {
    return $this->googleCloudBuildRepo;
  }
  
  public function setGoogleCloudStorage(SkaffoldGCSSource $googleCloudStorage)
  {
    $this->googleCloudStorage = $googleCloudStorage;
  }
  
  public function getGoogleCloudStorage()
  {
    return $this->googleCloudStorage;
  }
}


class_alias(SkaffoldModules::class, 'Google_Service_CloudDeploy_SkaffoldModules');
