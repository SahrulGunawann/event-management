<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ContinuousBackupInfo extends \Google\Collection
{
  protected $collection_key = 'schedule';
  
  public $earliestRestorableTime;
  
  public $enabledTime;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  
  public $schedule;

  
  public function setEarliestRestorableTime($earliestRestorableTime)
  {
    $this->earliestRestorableTime = $earliestRestorableTime;
  }
  
  public function getEarliestRestorableTime()
  {
    return $this->earliestRestorableTime;
  }
  
  public function setEnabledTime($enabledTime)
  {
    $this->enabledTime = $enabledTime;
  }
  
  public function getEnabledTime()
  {
    return $this->enabledTime;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
}


class_alias(ContinuousBackupInfo::class, 'Google_Service_CloudAlloyDBAdmin_ContinuousBackupInfo');
