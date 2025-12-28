<?php


namespace Google\Service\CloudComposer;

class ExitInfo extends \Google\Model
{
  
  public $error;
  
  public $exitCode;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  
  public function getExitCode()
  {
    return $this->exitCode;
  }
}


class_alias(ExitInfo::class, 'Google_Service_CloudComposer_ExitInfo');
