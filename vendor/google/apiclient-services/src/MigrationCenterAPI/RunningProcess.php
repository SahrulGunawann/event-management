<?php


namespace Google\Service\MigrationCenterAPI;

class RunningProcess extends \Google\Model
{
  
  public $attributes;
  
  public $cmdline;
  
  public $exePath;
  
  public $pid;
  
  public $user;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCmdline($cmdline)
  {
    $this->cmdline = $cmdline;
  }
  
  public function getCmdline()
  {
    return $this->cmdline;
  }
  
  public function setExePath($exePath)
  {
    $this->exePath = $exePath;
  }
  
  public function getExePath()
  {
    return $this->exePath;
  }
  
  public function setPid($pid)
  {
    $this->pid = $pid;
  }
  
  public function getPid()
  {
    return $this->pid;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(RunningProcess::class, 'Google_Service_MigrationCenterAPI_RunningProcess');
