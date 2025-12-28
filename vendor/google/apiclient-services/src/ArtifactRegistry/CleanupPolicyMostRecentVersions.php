<?php


namespace Google\Service\ArtifactRegistry;

class CleanupPolicyMostRecentVersions extends \Google\Collection
{
  protected $collection_key = 'packageNamePrefixes';
  
  public $keepCount;
  
  public $packageNamePrefixes;

  
  public function setKeepCount($keepCount)
  {
    $this->keepCount = $keepCount;
  }
  
  public function getKeepCount()
  {
    return $this->keepCount;
  }
  
  public function setPackageNamePrefixes($packageNamePrefixes)
  {
    $this->packageNamePrefixes = $packageNamePrefixes;
  }
  
  public function getPackageNamePrefixes()
  {
    return $this->packageNamePrefixes;
  }
}


class_alias(CleanupPolicyMostRecentVersions::class, 'Google_Service_ArtifactRegistry_CleanupPolicyMostRecentVersions');
