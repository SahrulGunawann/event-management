<?php


namespace Google\Service\CloudBuild;

class SourceProvenance extends \Google\Model
{
  protected $fileHashesType = FileHashes::class;
  protected $fileHashesDataType = 'map';
  protected $resolvedRepoSourceType = RepoSource::class;
  protected $resolvedRepoSourceDataType = '';
  protected $resolvedStorageSourceType = StorageSource::class;
  protected $resolvedStorageSourceDataType = '';
  protected $resolvedStorageSourceManifestType = StorageSourceManifest::class;
  protected $resolvedStorageSourceManifestDataType = '';

  
  public function setFileHashes($fileHashes)
  {
    $this->fileHashes = $fileHashes;
  }
  
  public function getFileHashes()
  {
    return $this->fileHashes;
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
  
  public function setResolvedStorageSourceManifest(StorageSourceManifest $resolvedStorageSourceManifest)
  {
    $this->resolvedStorageSourceManifest = $resolvedStorageSourceManifest;
  }
  
  public function getResolvedStorageSourceManifest()
  {
    return $this->resolvedStorageSourceManifest;
  }
}


class_alias(SourceProvenance::class, 'Google_Service_CloudBuild_SourceProvenance');
