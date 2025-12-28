<?php


namespace Google\Service\CloudAlloyDBAdmin;

class BackupDrInfo extends \Google\Collection
{
  protected $collection_key = 'previousWindows';
  protected $currentWindowType = BackupDrEnabledWindow::class;
  protected $currentWindowDataType = '';
  protected $previousWindowsType = BackupDrEnabledWindow::class;
  protected $previousWindowsDataType = 'array';

  
  public function setCurrentWindow(BackupDrEnabledWindow $currentWindow)
  {
    $this->currentWindow = $currentWindow;
  }
  
  public function getCurrentWindow()
  {
    return $this->currentWindow;
  }
  
  public function setPreviousWindows($previousWindows)
  {
    $this->previousWindows = $previousWindows;
  }
  
  public function getPreviousWindows()
  {
    return $this->previousWindows;
  }
}


class_alias(BackupDrInfo::class, 'Google_Service_CloudAlloyDBAdmin_BackupDrInfo');
