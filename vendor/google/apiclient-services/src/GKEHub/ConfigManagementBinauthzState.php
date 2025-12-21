<?php


namespace Google\Service\GKEHub;

class ConfigManagementBinauthzState extends \Google\Model
{
  
  public const WEBHOOK_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const WEBHOOK_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const WEBHOOK_INSTALLED = 'INSTALLED';
  
  public const WEBHOOK_ERROR = 'ERROR';
  
  public const WEBHOOK_PENDING = 'PENDING';
  protected $versionType = ConfigManagementBinauthzVersion::class;
  protected $versionDataType = '';
  
  public $webhook;

  
  public function setVersion(ConfigManagementBinauthzVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setWebhook($webhook)
  {
    $this->webhook = $webhook;
  }
  
  public function getWebhook()
  {
    return $this->webhook;
  }
}


class_alias(ConfigManagementBinauthzState::class, 'Google_Service_GKEHub_ConfigManagementBinauthzState');
