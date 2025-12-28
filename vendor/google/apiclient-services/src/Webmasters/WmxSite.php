<?php


namespace Google\Service\Webmasters;

class WmxSite extends \Google\Model
{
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


class_alias(WmxSite::class, 'Google_Service_Webmasters_WmxSite');
