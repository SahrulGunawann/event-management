<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeHardwareFleetDevicesResponse extends \Google\Collection
{
  protected $collection_key = 'storageReports';
  protected $cpuReportsType = GoogleChromeManagementV1DeviceHardwareCountReport::class;
  protected $cpuReportsDataType = 'array';
  protected $memoryReportsType = GoogleChromeManagementV1DeviceHardwareCountReport::class;
  protected $memoryReportsDataType = 'array';
  protected $modelReportsType = GoogleChromeManagementV1DeviceHardwareCountReport::class;
  protected $modelReportsDataType = 'array';
  protected $storageReportsType = GoogleChromeManagementV1DeviceHardwareCountReport::class;
  protected $storageReportsDataType = 'array';

  
  public function setCpuReports($cpuReports)
  {
    $this->cpuReports = $cpuReports;
  }
  
  public function getCpuReports()
  {
    return $this->cpuReports;
  }
  
  public function setMemoryReports($memoryReports)
  {
    $this->memoryReports = $memoryReports;
  }
  
  public function getMemoryReports()
  {
    return $this->memoryReports;
  }
  
  public function setModelReports($modelReports)
  {
    $this->modelReports = $modelReports;
  }
  
  public function getModelReports()
  {
    return $this->modelReports;
  }
  
  public function setStorageReports($storageReports)
  {
    $this->storageReports = $storageReports;
  }
  
  public function getStorageReports()
  {
    return $this->storageReports;
  }
}


class_alias(GoogleChromeManagementV1CountChromeHardwareFleetDevicesResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeHardwareFleetDevicesResponse');
