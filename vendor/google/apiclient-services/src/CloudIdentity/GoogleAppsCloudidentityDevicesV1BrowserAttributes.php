<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1BrowserAttributes extends \Google\Model
{
  protected $chromeBrowserInfoType = GoogleAppsCloudidentityDevicesV1BrowserInfo::class;
  protected $chromeBrowserInfoDataType = '';
  
  public $chromeProfileId;
  
  public $lastProfileSyncTime;

  
  public function setChromeBrowserInfo(GoogleAppsCloudidentityDevicesV1BrowserInfo $chromeBrowserInfo)
  {
    $this->chromeBrowserInfo = $chromeBrowserInfo;
  }
  
  public function getChromeBrowserInfo()
  {
    return $this->chromeBrowserInfo;
  }
  
  public function setChromeProfileId($chromeProfileId)
  {
    $this->chromeProfileId = $chromeProfileId;
  }
  
  public function getChromeProfileId()
  {
    return $this->chromeProfileId;
  }
  
  public function setLastProfileSyncTime($lastProfileSyncTime)
  {
    $this->lastProfileSyncTime = $lastProfileSyncTime;
  }
  
  public function getLastProfileSyncTime()
  {
    return $this->lastProfileSyncTime;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1BrowserAttributes::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1BrowserAttributes');
