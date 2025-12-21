<?php


namespace Google\Service\OSConfig;

class ExecStep extends \Google\Model
{
  protected $linuxExecStepConfigType = ExecStepConfig::class;
  protected $linuxExecStepConfigDataType = '';
  protected $windowsExecStepConfigType = ExecStepConfig::class;
  protected $windowsExecStepConfigDataType = '';

  
  public function setLinuxExecStepConfig(ExecStepConfig $linuxExecStepConfig)
  {
    $this->linuxExecStepConfig = $linuxExecStepConfig;
  }
  
  public function getLinuxExecStepConfig()
  {
    return $this->linuxExecStepConfig;
  }
  
  public function setWindowsExecStepConfig(ExecStepConfig $windowsExecStepConfig)
  {
    $this->windowsExecStepConfig = $windowsExecStepConfig;
  }
  
  public function getWindowsExecStepConfig()
  {
    return $this->windowsExecStepConfig;
  }
}


class_alias(ExecStep::class, 'Google_Service_OSConfig_ExecStep');
