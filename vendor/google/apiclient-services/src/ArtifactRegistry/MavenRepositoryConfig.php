<?php


namespace Google\Service\ArtifactRegistry;

class MavenRepositoryConfig extends \Google\Model
{
  
  public const VERSION_POLICY_VERSION_POLICY_UNSPECIFIED = 'VERSION_POLICY_UNSPECIFIED';
  
  public const VERSION_POLICY_RELEASE = 'RELEASE';
  
  public const VERSION_POLICY_SNAPSHOT = 'SNAPSHOT';
  
  public $allowSnapshotOverwrites;
  
  public $versionPolicy;

  
  public function setAllowSnapshotOverwrites($allowSnapshotOverwrites)
  {
    $this->allowSnapshotOverwrites = $allowSnapshotOverwrites;
  }
  
  public function getAllowSnapshotOverwrites()
  {
    return $this->allowSnapshotOverwrites;
  }
  
  public function setVersionPolicy($versionPolicy)
  {
    $this->versionPolicy = $versionPolicy;
  }
  
  public function getVersionPolicy()
  {
    return $this->versionPolicy;
  }
}


class_alias(MavenRepositoryConfig::class, 'Google_Service_ArtifactRegistry_MavenRepositoryConfig');
