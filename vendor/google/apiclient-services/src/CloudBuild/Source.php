<?php


namespace Google\Service\CloudBuild;

class Source extends \Google\Model
{
  protected $connectedRepositoryType = ConnectedRepository::class;
  protected $connectedRepositoryDataType = '';
  protected $gitSourceType = GitSource::class;
  protected $gitSourceDataType = '';
  protected $repoSourceType = RepoSource::class;
  protected $repoSourceDataType = '';
  protected $storageSourceType = StorageSource::class;
  protected $storageSourceDataType = '';
  protected $storageSourceManifestType = StorageSourceManifest::class;
  protected $storageSourceManifestDataType = '';

  
  public function setConnectedRepository(ConnectedRepository $connectedRepository)
  {
    $this->connectedRepository = $connectedRepository;
  }
  
  public function getConnectedRepository()
  {
    return $this->connectedRepository;
  }
  
  public function setGitSource(GitSource $gitSource)
  {
    $this->gitSource = $gitSource;
  }
  
  public function getGitSource()
  {
    return $this->gitSource;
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
  
  public function setStorageSourceManifest(StorageSourceManifest $storageSourceManifest)
  {
    $this->storageSourceManifest = $storageSourceManifest;
  }
  
  public function getStorageSourceManifest()
  {
    return $this->storageSourceManifest;
  }
}


class_alias(Source::class, 'Google_Service_CloudBuild_Source');
