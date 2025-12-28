<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCloudLoggingDetails extends \Google\Model
{
  
  public const CLOUD_LOGGING_SEVERITY_CLOUD_LOGGING_SEVERITY_UNSPECIFIED = 'CLOUD_LOGGING_SEVERITY_UNSPECIFIED';
  
  public const CLOUD_LOGGING_SEVERITY_INFO = 'INFO';
  
  public const CLOUD_LOGGING_SEVERITY_ERROR = 'ERROR';
  
  public const CLOUD_LOGGING_SEVERITY_WARNING = 'WARNING';
  
  public $cloudLoggingSeverity;
  
  public $enableCloudLogging;

  
  public function setCloudLoggingSeverity($cloudLoggingSeverity)
  {
    $this->cloudLoggingSeverity = $cloudLoggingSeverity;
  }
  
  public function getCloudLoggingSeverity()
  {
    return $this->cloudLoggingSeverity;
  }
  
  public function setEnableCloudLogging($enableCloudLogging)
  {
    $this->enableCloudLogging = $enableCloudLogging;
  }
  
  public function getEnableCloudLogging()
  {
    return $this->enableCloudLogging;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCloudLoggingDetails::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCloudLoggingDetails');
