<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1UserPrintReport extends \Google\Model
{
  
  public $deviceCount;
  
  public $jobCount;
  
  public $printerCount;
  
  public $userEmail;
  
  public $userId;

  
  public function setDeviceCount($deviceCount)
  {
    $this->deviceCount = $deviceCount;
  }
  
  public function getDeviceCount()
  {
    return $this->deviceCount;
  }
  
  public function setJobCount($jobCount)
  {
    $this->jobCount = $jobCount;
  }
  
  public function getJobCount()
  {
    return $this->jobCount;
  }
  
  public function setPrinterCount($printerCount)
  {
    $this->printerCount = $printerCount;
  }
  
  public function getPrinterCount()
  {
    return $this->printerCount;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleChromeManagementV1UserPrintReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1UserPrintReport');
