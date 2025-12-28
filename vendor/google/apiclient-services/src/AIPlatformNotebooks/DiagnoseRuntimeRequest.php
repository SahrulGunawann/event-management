<?php


namespace Google\Service\AIPlatformNotebooks;

class DiagnoseRuntimeRequest extends \Google\Model
{
  protected $diagnosticConfigType = DiagnosticConfig::class;
  protected $diagnosticConfigDataType = '';
  public $diagnosticConfig;

  
  public function setDiagnosticConfig(DiagnosticConfig $diagnosticConfig)
  {
    $this->diagnosticConfig = $diagnosticConfig;
  }
  
  public function getDiagnosticConfig()
  {
    return $this->diagnosticConfig;
  }
}


class_alias(DiagnoseRuntimeRequest::class, 'Google_Service_AIPlatformNotebooks_DiagnoseRuntimeRequest');
