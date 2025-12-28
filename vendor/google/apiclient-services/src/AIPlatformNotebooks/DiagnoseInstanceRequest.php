<?php


namespace Google\Service\AIPlatformNotebooks;

class DiagnoseInstanceRequest extends \Google\Model
{
  protected $diagnosticConfigType = DiagnosticConfig::class;
  protected $diagnosticConfigDataType = '';
  
  public $timeoutMinutes;

  
  public function setDiagnosticConfig(DiagnosticConfig $diagnosticConfig)
  {
    $this->diagnosticConfig = $diagnosticConfig;
  }
  
  public function getDiagnosticConfig()
  {
    return $this->diagnosticConfig;
  }
  
  public function setTimeoutMinutes($timeoutMinutes)
  {
    $this->timeoutMinutes = $timeoutMinutes;
  }
  
  public function getTimeoutMinutes()
  {
    return $this->timeoutMinutes;
  }
}


class_alias(DiagnoseInstanceRequest::class, 'Google_Service_AIPlatformNotebooks_DiagnoseInstanceRequest');
