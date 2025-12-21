<?php


namespace Google\Service\MigrationCenterAPI;

class ImportError extends \Google\Model
{
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  public const SEVERITY_ERROR = 'ERROR';
  public const SEVERITY_WARNING = 'WARNING';
  public const SEVERITY_INFO = 'INFO';
  
  public $errorDetails;
  
  public $severity;

  
  public function setErrorDetails($errorDetails)
  {
    $this->errorDetails = $errorDetails;
  }
  
  public function getErrorDetails()
  {
    return $this->errorDetails;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(ImportError::class, 'Google_Service_MigrationCenterAPI_ImportError');
