<?php


namespace Google\Service\CloudFunctions;

class Source extends \Google\Model
{
  
  public $gitUri;
  protected $repoSourceType = RepoSource::class;
  protected $repoSourceDataType = '';
  protected $storageSourceType = StorageSource::class;
  protected $storageSourceDataType = '';

  
  public function setGitUri($gitUri)
  {
    $this->gitUri = $gitUri;
  }
  
  public function getGitUri()
  {
    return $this->gitUri;
  }
  
  public function setRepoSource(RepoSource $repoSource)
  {
    $this->repoSource = $repoSource;
  }
  
  public function getRepoSource()
  {
    return $this->repoSource;
  }
  
  public function setStorageSource(StorageSource $storageSource)
  {
    $this->storageSource = $storageSource;
  }
  
  public function getStorageSource()
  {
    return $this->storageSource;
  }
}


class_alias(Source::class, 'Google_Service_CloudFunctions_Source');
