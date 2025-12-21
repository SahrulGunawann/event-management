<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1RuntimeCountersReport extends \Google\Model
{
  
  public $enterHibernationCount;
  
  public $enterPoweroffCount;
  
  public $enterSleepCount;
  
  public $reportTime;
  
  public $uptimeRuntimeDuration;

  
  public function setEnterHibernationCount($enterHibernationCount)
  {
    $this->enterHibernationCount = $enterHibernationCount;
  }
  
  public function getEnterHibernationCount()
  {
    return $this->enterHibernationCount;
  }
  
  public function setEnterPoweroffCount($enterPoweroffCount)
  {
    $this->enterPoweroffCount = $enterPoweroffCount;
  }
  
  public function getEnterPoweroffCount()
  {
    return $this->enterPoweroffCount;
  }
  
  public function setEnterSleepCount($enterSleepCount)
  {
    $this->enterSleepCount = $enterSleepCount;
  }
  
  public function getEnterSleepCount()
  {
    return $this->enterSleepCount;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setUptimeRuntimeDuration($uptimeRuntimeDuration)
  {
    $this->uptimeRuntimeDuration = $uptimeRuntimeDuration;
  }
  
  public function getUptimeRuntimeDuration()
  {
    return $this->uptimeRuntimeDuration;
  }
}


class_alias(GoogleChromeManagementV1RuntimeCountersReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1RuntimeCountersReport');
