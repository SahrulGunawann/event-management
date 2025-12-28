<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Trigger extends \Google\Model
{
  protected $manualType = GooglePrivacyDlpV2Manual::class;
  protected $manualDataType = '';
  protected $scheduleType = GooglePrivacyDlpV2Schedule::class;
  protected $scheduleDataType = '';

  
  public function setManual(GooglePrivacyDlpV2Manual $manual)
  {
    $this->manual = $manual;
  }
  
  public function getManual()
  {
    return $this->manual;
  }
  
  public function setSchedule(GooglePrivacyDlpV2Schedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
}


class_alias(GooglePrivacyDlpV2Trigger::class, 'Google_Service_DLP_GooglePrivacyDlpV2Trigger');
