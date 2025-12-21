<?php


namespace Google\Service\CloudAlloyDBAdmin;

class AutomatedBackupPolicy extends \Google\Model
{
  
  public $backupWindow;
  
  public $enabled;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $labels;
  
  public $location;
  protected $quantityBasedRetentionType = QuantityBasedRetention::class;
  protected $quantityBasedRetentionDataType = '';
  protected $timeBasedRetentionType = TimeBasedRetention::class;
  protected $timeBasedRetentionDataType = '';
  protected $weeklyScheduleType = WeeklySchedule::class;
  protected $weeklyScheduleDataType = '';

  
  public function setBackupWindow($backupWindow)
  {
    $this->backupWindow = $backupWindow;
  }
  
  public function getBackupWindow()
  {
    return $this->backupWindow;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setQuantityBasedRetention(QuantityBasedRetention $quantityBasedRetention)
  {
    $this->quantityBasedRetention = $quantityBasedRetention;
  }
  
  public function getQuantityBasedRetention()
  {
    return $this->quantityBasedRetention;
  }
  
  public function setTimeBasedRetention(TimeBasedRetention $timeBasedRetention)
  {
    $this->timeBasedRetention = $timeBasedRetention;
  }
  
  public function getTimeBasedRetention()
  {
    return $this->timeBasedRetention;
  }
  
  public function setWeeklySchedule(WeeklySchedule $weeklySchedule)
  {
    $this->weeklySchedule = $weeklySchedule;
  }
  
  public function getWeeklySchedule()
  {
    return $this->weeklySchedule;
  }
}


class_alias(AutomatedBackupPolicy::class, 'Google_Service_CloudAlloyDBAdmin_AutomatedBackupPolicy');
