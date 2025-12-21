<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1BootPerformanceReport extends \Google\Model
{
  
  public const SHUTDOWN_REASON_SHUTDOWN_REASON_UNSPECIFIED = 'SHUTDOWN_REASON_UNSPECIFIED';
  
  public const SHUTDOWN_REASON_USER_REQUEST = 'USER_REQUEST';
  
  public const SHUTDOWN_REASON_SYSTEM_UPDATE = 'SYSTEM_UPDATE';
  
  public const SHUTDOWN_REASON_LOW_BATTERY = 'LOW_BATTERY';
  
  public const SHUTDOWN_REASON_OTHER = 'OTHER';
  
  public $bootUpDuration;
  
  public $bootUpTime;
  
  public $reportTime;
  
  public $shutdownDuration;
  
  public $shutdownReason;
  
  public $shutdownTime;

  
  public function setBootUpDuration($bootUpDuration)
  {
    $this->bootUpDuration = $bootUpDuration;
  }
  
  public function getBootUpDuration()
  {
    return $this->bootUpDuration;
  }
  
  public function setBootUpTime($bootUpTime)
  {
    $this->bootUpTime = $bootUpTime;
  }
  
  public function getBootUpTime()
  {
    return $this->bootUpTime;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setShutdownDuration($shutdownDuration)
  {
    $this->shutdownDuration = $shutdownDuration;
  }
  
  public function getShutdownDuration()
  {
    return $this->shutdownDuration;
  }
  
  public function setShutdownReason($shutdownReason)
  {
    $this->shutdownReason = $shutdownReason;
  }
  
  public function getShutdownReason()
  {
    return $this->shutdownReason;
  }
  
  public function setShutdownTime($shutdownTime)
  {
    $this->shutdownTime = $shutdownTime;
  }
  
  public function getShutdownTime()
  {
    return $this->shutdownTime;
  }
}


class_alias(GoogleChromeManagementV1BootPerformanceReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1BootPerformanceReport');
