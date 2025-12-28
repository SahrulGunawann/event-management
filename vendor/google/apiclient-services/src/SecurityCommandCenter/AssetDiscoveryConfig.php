<?php


namespace Google\Service\SecurityCommandCenter;

class AssetDiscoveryConfig extends \Google\Collection
{
  
  public const INCLUSION_MODE_INCLUSION_MODE_UNSPECIFIED = 'INCLUSION_MODE_UNSPECIFIED';
  
  public const INCLUSION_MODE_INCLUDE_ONLY = 'INCLUDE_ONLY';
  
  public const INCLUSION_MODE_EXCLUDE = 'EXCLUDE';
  protected $collection_key = 'projectIds';
  
  public $folderIds;
  
  public $inclusionMode;
  
  public $projectIds;

  
  public function setFolderIds($folderIds)
  {
    $this->folderIds = $folderIds;
  }
  
  public function getFolderIds()
  {
    return $this->folderIds;
  }
  
  public function setInclusionMode($inclusionMode)
  {
    $this->inclusionMode = $inclusionMode;
  }
  
  public function getInclusionMode()
  {
    return $this->inclusionMode;
  }
  
  public function setProjectIds($projectIds)
  {
    $this->projectIds = $projectIds;
  }
  
  public function getProjectIds()
  {
    return $this->projectIds;
  }
}


class_alias(AssetDiscoveryConfig::class, 'Google_Service_SecurityCommandCenter_AssetDiscoveryConfig');
