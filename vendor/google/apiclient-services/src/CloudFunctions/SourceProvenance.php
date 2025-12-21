<?php


namespace Google\Service\CloudFunctions;

class SourceProvenance extends \Google\Model
{
  
  public $gitUri;
  protected $resolvedRepoSourceType = RepoSource::class;
  protected $resolvedRepoSourceDataType = '';
  protected $resolvedStorageSourceType = StorageSource::class;
  protected $resolvedStorageSourceDataType = '';

  
  public function setGitUri($gitUri)
  {
    $this->gitUri = $gitUri;
  }
  
  public function getGitUri()
  {
    return $this->gitUri;
  }
  
  public function setResolvedRepoSource(RepoSource $resolvedRepoSource)
  {
    $this->resolvedRepoSource = $resolvedRepoSource;
  }
  
  public function getResolvedRepoSource()
  {
    return $this->resolvedRepoSource;
  }
  
  public function setResolvedStorageSource(StorageSource $resolvedStorageSource)
  {
    $this->resolvedStorageSource = $resolvedStorageSource;
  }
  
  public function getResolvedStorageSource()
  {
    return $this->resolvedStorageSource;
  }
}


class_alias(SourceProvenance::class, 'Google_Service_CloudFunctions_SourceProvenance');
