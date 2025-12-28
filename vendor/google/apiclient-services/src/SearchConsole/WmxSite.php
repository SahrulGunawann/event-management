<?php


namespace Google\Service\SearchConsole;

class WmxSite extends \Google\Model
{
  public const PERMISSION_LEVEL_SITE_PERMISSION_LEVEL_UNSPECIFIED = 'SITE_PERMISSION_LEVEL_UNSPECIFIED';
  
  public const PERMISSION_LEVEL_SITE_OWNER = 'SITE_OWNER';
  
  public const PERMISSION_LEVEL_SITE_FULL_USER = 'SITE_FULL_USER';
  
  public const PERMISSION_LEVEL_SITE_RESTRICTED_USER = 'SITE_RESTRICTED_USER';
  
  public const PERMISSION_LEVEL_SITE_UNVERIFIED_USER = 'SITE_UNVERIFIED_USER';
  
  public $permissionLevel;
  
  public $siteUrl;

  
  public function setPermissionLevel($permissionLevel)
  {
    $this->permissionLevel = $permissionLevel;
  }
  
  public function getPermissionLevel()
  {
    return $this->permissionLevel;
  }
  
  public function setSiteUrl($siteUrl)
  {
    $this->siteUrl = $siteUrl;
  }
  
  public function getSiteUrl()
  {
    return $this->siteUrl;
  }
}


class_alias(WmxSite::class, 'Google_Service_SearchConsole_WmxSite');
