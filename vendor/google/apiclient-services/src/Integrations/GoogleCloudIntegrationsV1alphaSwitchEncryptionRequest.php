<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSwitchEncryptionRequest extends \Google\Model
{
  protected $cloudKmsConfigType = GoogleCloudIntegrationsV1alphaCloudKmsConfig::class;
  protected $cloudKmsConfigDataType = '';

  
  public function setCloudKmsConfig(GoogleCloudIntegrationsV1alphaCloudKmsConfig $cloudKmsConfig)
  {
    $this->cloudKmsConfig = $cloudKmsConfig;
  }
  
  public function getCloudKmsConfig()
  {
    return $this->cloudKmsConfig;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSwitchEncryptionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSwitchEncryptionRequest');
