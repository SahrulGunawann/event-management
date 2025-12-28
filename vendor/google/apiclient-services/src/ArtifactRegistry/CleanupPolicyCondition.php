<?php


namespace Google\Service\ArtifactRegistry;

class CleanupPolicyCondition extends \Google\Collection
{
  
  public const TAG_STATE_TAG_STATE_UNSPECIFIED = 'TAG_STATE_UNSPECIFIED';
  
  public const TAG_STATE_TAGGED = 'TAGGED';
  
  public const TAG_STATE_UNTAGGED = 'UNTAGGED';
  
  public const TAG_STATE_ANY = 'ANY';
  protected $collection_key = 'versionNamePrefixes';
  
  public $newerThan;
  
  public $olderThan;
  
  public $packageNamePrefixes;
  
  public $tagPrefixes;
  
  public $tagState;
  
  public $versionNamePrefixes;

  
  public function setNewerThan($newerThan)
  {
    $this->newerThan = $newerThan;
  }
  
  public function getNewerThan()
  {
    return $this->newerThan;
  }
  
  public function setOlderThan($olderThan)
  {
    $this->olderThan = $olderThan;
  }
  
  public function getOlderThan()
  {
    return $this->olderThan;
  }
  
  public function setPackageNamePrefixes($packageNamePrefixes)
  {
    $this->packageNamePrefixes = $packageNamePrefixes;
  }
  
  public function getPackageNamePrefixes()
  {
    return $this->packageNamePrefixes;
  }
  
  public function setTagPrefixes($tagPrefixes)
  {
    $this->tagPrefixes = $tagPrefixes;
  }
  
  public function getTagPrefixes()
  {
    return $this->tagPrefixes;
  }
  
  public function setTagState($tagState)
  {
    $this->tagState = $tagState;
  }
  
  public function getTagState()
  {
    return $this->tagState;
  }
  
  public function setVersionNamePrefixes($versionNamePrefixes)
  {
    $this->versionNamePrefixes = $versionNamePrefixes;
  }
  
  public function getVersionNamePrefixes()
  {
    return $this->versionNamePrefixes;
  }
}


class_alias(CleanupPolicyCondition::class, 'Google_Service_ArtifactRegistry_CleanupPolicyCondition');
