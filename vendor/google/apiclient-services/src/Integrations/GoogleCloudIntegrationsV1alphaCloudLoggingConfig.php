<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCloudLoggingConfig extends \Google\Model
{
  
  public $bucket;
  
  public $enableCloudLogging;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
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


class_alias(GoogleCloudIntegrationsV1alphaCloudLoggingConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCloudLoggingConfig');
