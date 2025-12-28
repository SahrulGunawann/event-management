<?php


namespace Google\Service\AdSenseHost;

class AdUnitContentAdsSettings extends \Google\Model
{
  protected $backupOptionType = AdUnitContentAdsSettingsBackupOption::class;
  protected $backupOptionDataType = '';
  
  public $size;
  
  public $type;

  
  public function setBackupOption(AdUnitContentAdsSettingsBackupOption $backupOption)
  {
    $this->backupOption = $backupOption;
  }
  
  public function getBackupOption()
  {
    return $this->backupOption;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AdUnitContentAdsSettings::class, 'Google_Service_AdSenseHost_AdUnitContentAdsSettings');
