<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaFile extends \Google\Model
{
  
  public const TYPE_INTEGRATION_FILE_UNSPECIFIED = 'INTEGRATION_FILE_UNSPECIFIED';
  
  public const TYPE_INTEGRATION = 'INTEGRATION';
  
  public const TYPE_INTEGRATION_CONFIG_VARIABLES = 'INTEGRATION_CONFIG_VARIABLES';
  
  public $integrationConfig;
  protected $integrationVersionType = GoogleCloudIntegrationsV1alphaIntegrationVersion::class;
  protected $integrationVersionDataType = '';
  
  public $type;

  
  public function setIntegrationConfig($integrationConfig)
  {
    $this->integrationConfig = $integrationConfig;
  }
  
  public function getIntegrationConfig()
  {
    return $this->integrationConfig;
  }
  
  public function setIntegrationVersion(GoogleCloudIntegrationsV1alphaIntegrationVersion $integrationVersion)
  {
    $this->integrationVersion = $integrationVersion;
  }
  
  public function getIntegrationVersion()
  {
    return $this->integrationVersion;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaFile::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaFile');
