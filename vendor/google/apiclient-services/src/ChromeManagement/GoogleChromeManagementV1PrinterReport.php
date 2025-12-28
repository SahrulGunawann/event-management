<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1PrinterReport extends \Google\Model
{
  
  public $deviceCount;
  
  public $jobCount;
  
  public $printer;
  
  public $printerId;
  
  public $printerModel;
  
  public $userCount;

  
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
  
  public function setPrinter($printer)
  {
    $this->printer = $printer;
  }
  
  public function getPrinter()
  {
    return $this->printer;
  }
  
  public function setPrinterId($printerId)
  {
    $this->printerId = $printerId;
  }
  
  public function getPrinterId()
  {
    return $this->printerId;
  }
  
  public function setPrinterModel($printerModel)
  {
    $this->printerModel = $printerModel;
  }
  
  public function getPrinterModel()
  {
    return $this->printerModel;
  }
  
  public function setUserCount($userCount)
  {
    $this->userCount = $userCount;
  }
  
  public function getUserCount()
  {
    return $this->userCount;
  }
}


class_alias(GoogleChromeManagementV1PrinterReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1PrinterReport');
