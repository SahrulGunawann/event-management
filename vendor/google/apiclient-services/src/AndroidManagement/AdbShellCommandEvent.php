<?php


namespace Google\Service\AndroidManagement;

class AdbShellCommandEvent extends \Google\Model
{
  
  public $shellCmd;

  
  public function setShellCmd($shellCmd)
  {
    $this->shellCmd = $shellCmd;
  }
  
  public function getShellCmd()
  {
    return $this->shellCmd;
  }
}


class_alias(AdbShellCommandEvent::class, 'Google_Service_AndroidManagement_AdbShellCommandEvent');
