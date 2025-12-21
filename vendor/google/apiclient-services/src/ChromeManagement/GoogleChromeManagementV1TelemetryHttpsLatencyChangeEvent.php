<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryHttpsLatencyChangeEvent extends \Google\Model
{
  
  public const HTTPS_LATENCY_STATE_HTTPS_LATENCY_STATE_UNSPECIFIED = 'HTTPS_LATENCY_STATE_UNSPECIFIED';
  
  public const HTTPS_LATENCY_STATE_RECOVERY = 'RECOVERY';
  
  public const HTTPS_LATENCY_STATE_PROBLEM = 'PROBLEM';
  protected $httpsLatencyRoutineDataType = GoogleChromeManagementV1HttpsLatencyRoutineData::class;
  protected $httpsLatencyRoutineDataDataType = '';
  
  public $httpsLatencyState;

  
  public function setHttpsLatencyRoutineData(GoogleChromeManagementV1HttpsLatencyRoutineData $httpsLatencyRoutineData)
  {
    $this->httpsLatencyRoutineData = $httpsLatencyRoutineData;
  }
  
  public function getHttpsLatencyRoutineData()
  {
    return $this->httpsLatencyRoutineData;
  }
  
  public function setHttpsLatencyState($httpsLatencyState)
  {
    $this->httpsLatencyState = $httpsLatencyState;
  }
  
  public function getHttpsLatencyState()
  {
    return $this->httpsLatencyState;
  }
}


class_alias(GoogleChromeManagementV1TelemetryHttpsLatencyChangeEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryHttpsLatencyChangeEvent');
