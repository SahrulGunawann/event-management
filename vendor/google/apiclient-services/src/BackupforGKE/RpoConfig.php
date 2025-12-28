<?php


namespace Google\Service\BackupforGKE;

class RpoConfig extends \Google\Collection
{
  protected $collection_key = 'exclusionWindows';
  protected $exclusionWindowsType = ExclusionWindow::class;
  protected $exclusionWindowsDataType = 'array';
  
  public $targetRpoMinutes;

  
  public function setExclusionWindows($exclusionWindows)
  {
    $this->exclusionWindows = $exclusionWindows;
  }
  
  public function getExclusionWindows()
  {
    return $this->exclusionWindows;
  }
  
  public function setTargetRpoMinutes($targetRpoMinutes)
  {
    $this->targetRpoMinutes = $targetRpoMinutes;
  }
  
  public function getTargetRpoMinutes()
  {
    return $this->targetRpoMinutes;
  }
}


class_alias(RpoConfig::class, 'Google_Service_BackupforGKE_RpoConfig');
