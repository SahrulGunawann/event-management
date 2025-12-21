<?php


namespace Google\Service\CloudBuild;

class Probe extends \Google\Model
{
  protected $execType = ExecAction::class;
  protected $execDataType = '';
  
  public $periodSeconds;

  
  public function setExec(ExecAction $exec)
  {
    $this->exec = $exec;
  }
  
  public function getExec()
  {
    return $this->exec;
  }
  
  public function setPeriodSeconds($periodSeconds)
  {
    $this->periodSeconds = $periodSeconds;
  }
  
  public function getPeriodSeconds()
  {
    return $this->periodSeconds;
  }
}


class_alias(Probe::class, 'Google_Service_CloudBuild_Probe');
