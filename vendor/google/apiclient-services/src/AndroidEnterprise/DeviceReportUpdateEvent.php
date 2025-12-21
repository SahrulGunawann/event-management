<?php


namespace Google\Service\AndroidEnterprise;

class DeviceReportUpdateEvent extends \Google\Model
{
  
  public $deviceId;
  protected $reportType = DeviceReport::class;
  protected $reportDataType = '';
  
  public $userId;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setReport(DeviceReport $report)
  {
    $this->report = $report;
  }
  
  public function getReport()
  {
    return $this->report;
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


class_alias(DeviceReportUpdateEvent::class, 'Google_Service_AndroidEnterprise_DeviceReportUpdateEvent');
