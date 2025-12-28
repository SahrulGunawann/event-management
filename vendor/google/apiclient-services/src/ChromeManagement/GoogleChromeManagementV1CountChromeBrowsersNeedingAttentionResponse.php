<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeBrowsersNeedingAttentionResponse extends \Google\Model
{
  
  public $noRecentActivityCount;
  
  public $pendingBrowserUpdateCount;
  
  public $recentlyEnrolledCount;

  
  public function setNoRecentActivityCount($noRecentActivityCount)
  {
    $this->noRecentActivityCount = $noRecentActivityCount;
  }
  
  public function getNoRecentActivityCount()
  {
    return $this->noRecentActivityCount;
  }
  
  public function setPendingBrowserUpdateCount($pendingBrowserUpdateCount)
  {
    $this->pendingBrowserUpdateCount = $pendingBrowserUpdateCount;
  }
  
  public function getPendingBrowserUpdateCount()
  {
    return $this->pendingBrowserUpdateCount;
  }
  
  public function setRecentlyEnrolledCount($recentlyEnrolledCount)
  {
    $this->recentlyEnrolledCount = $recentlyEnrolledCount;
  }
  
  public function getRecentlyEnrolledCount()
  {
    return $this->recentlyEnrolledCount;
  }
}


class_alias(GoogleChromeManagementV1CountChromeBrowsersNeedingAttentionResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeBrowsersNeedingAttentionResponse');
