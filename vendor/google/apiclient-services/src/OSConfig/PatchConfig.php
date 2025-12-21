<?php


namespace Google\Service\OSConfig;

class PatchConfig extends \Google\Model
{
  protected $aptType = AptSettings::class;
  protected $aptDataType = '';
  protected $gooType = GooSettings::class;
  protected $gooDataType = '';
  
  public $migInstancesAllowed;
  protected $postStepType = ExecStep::class;
  protected $postStepDataType = '';
  protected $preStepType = ExecStep::class;
  protected $preStepDataType = '';
  
  public $rebootConfig;
  protected $windowsUpdateType = WindowsUpdateSettings::class;
  protected $windowsUpdateDataType = '';
  protected $yumType = YumSettings::class;
  protected $yumDataType = '';
  protected $zypperType = ZypperSettings::class;
  protected $zypperDataType = '';

  
  public function setApt(AptSettings $apt)
  {
    $this->apt = $apt;
  }
  
  public function getApt()
  {
    return $this->apt;
  }
  
  public function setGoo(GooSettings $goo)
  {
    $this->goo = $goo;
  }
  
  public function getGoo()
  {
    return $this->goo;
  }
  
  public function setMigInstancesAllowed($migInstancesAllowed)
  {
    $this->migInstancesAllowed = $migInstancesAllowed;
  }
  
  public function getMigInstancesAllowed()
  {
    return $this->migInstancesAllowed;
  }
  
  public function setPostStep(ExecStep $postStep)
  {
    $this->postStep = $postStep;
  }
  
  public function getPostStep()
  {
    return $this->postStep;
  }
  
  public function setPreStep(ExecStep $preStep)
  {
    $this->preStep = $preStep;
  }
  
  public function getPreStep()
  {
    return $this->preStep;
  }
  
  public function setRebootConfig($rebootConfig)
  {
    $this->rebootConfig = $rebootConfig;
  }
  
  public function getRebootConfig()
  {
    return $this->rebootConfig;
  }
  
  public function setWindowsUpdate(WindowsUpdateSettings $windowsUpdate)
  {
    $this->windowsUpdate = $windowsUpdate;
  }
  
  public function getWindowsUpdate()
  {
    return $this->windowsUpdate;
  }
  
  public function setYum(YumSettings $yum)
  {
    $this->yum = $yum;
  }
  
  public function getYum()
  {
    return $this->yum;
  }
  
  public function setZypper(ZypperSettings $zypper)
  {
    $this->zypper = $zypper;
  }
  
  public function getZypper()
  {
    return $this->zypper;
  }
}


class_alias(PatchConfig::class, 'Google_Service_OSConfig_PatchConfig');
