<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ChromeAppSiteAccess extends \Google\Model
{
  
  public $hostMatch;

  
  public function setHostMatch($hostMatch)
  {
    $this->hostMatch = $hostMatch;
  }
  
  public function getHostMatch()
  {
    return $this->hostMatch;
  }
}


class_alias(GoogleChromeManagementV1ChromeAppSiteAccess::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ChromeAppSiteAccess');
