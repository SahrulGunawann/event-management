<?php


namespace Google\Service\Compute;

class ShareSettings extends \Google\Model
{
  
  public const SHARE_TYPE_LOCAL = 'LOCAL';
  
  public const SHARE_TYPE_ORGANIZATION = 'ORGANIZATION';
  
  public const SHARE_TYPE_SHARE_TYPE_UNSPECIFIED = 'SHARE_TYPE_UNSPECIFIED';
  
  public const SHARE_TYPE_SPECIFIC_PROJECTS = 'SPECIFIC_PROJECTS';
  protected $projectMapType = ShareSettingsProjectConfig::class;
  protected $projectMapDataType = 'map';
  
  public $shareType;

  
  public function setProjectMap($projectMap)
  {
    $this->projectMap = $projectMap;
  }
  
  public function getProjectMap()
  {
    return $this->projectMap;
  }
  
  public function setShareType($shareType)
  {
    $this->shareType = $shareType;
  }
  
  public function getShareType()
  {
    return $this->shareType;
  }
}


class_alias(ShareSettings::class, 'Google_Service_Compute_ShareSettings');
