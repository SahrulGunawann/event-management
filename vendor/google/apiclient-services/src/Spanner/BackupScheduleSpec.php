<?php


namespace Google\Service\Spanner;

class BackupScheduleSpec extends \Google\Model
{
  protected $cronSpecType = CrontabSpec::class;
  protected $cronSpecDataType = '';

  
  public function setCronSpec(CrontabSpec $cronSpec)
  {
    $this->cronSpec = $cronSpec;
  }
  
  public function getCronSpec()
  {
    return $this->cronSpec;
  }
}


class_alias(BackupScheduleSpec::class, 'Google_Service_Spanner_BackupScheduleSpec');
