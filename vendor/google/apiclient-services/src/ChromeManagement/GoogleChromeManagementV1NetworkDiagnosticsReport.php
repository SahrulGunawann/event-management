<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1NetworkDiagnosticsReport extends \Google\Model
{
  protected $httpsLatencyDataType = GoogleChromeManagementV1HttpsLatencyRoutineData::class;
  protected $httpsLatencyDataDataType = '';
  
  public $reportTime;

  
  public function setHttpsLatencyData(GoogleChromeManagementV1HttpsLatencyRoutineData $httpsLatencyData)
  {
    $this->httpsLatencyData = $httpsLatencyData;
  }
  
  public function getHttpsLatencyData()
  {
    return $this->httpsLatencyData;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
}


class_alias(GoogleChromeManagementV1NetworkDiagnosticsReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1NetworkDiagnosticsReport');
