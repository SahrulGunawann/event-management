<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountPrintJobsByUserResponse extends \Google\Collection
{
  protected $collection_key = 'userPrintReports';
  
  public $nextPageToken;
  
  public $totalSize;
  protected $userPrintReportsType = GoogleChromeManagementV1UserPrintReport::class;
  protected $userPrintReportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
  
  public function setUserPrintReports($userPrintReports)
  {
    $this->userPrintReports = $userPrintReports;
  }
  
  public function getUserPrintReports()
  {
    return $this->userPrintReports;
  }
}


class_alias(GoogleChromeManagementV1CountPrintJobsByUserResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountPrintJobsByUserResponse');
