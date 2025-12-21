<?php


namespace Google\Service\GKEHub;

class ConfigManagementBinauthzVersion extends \Google\Model
{
  
  public $webhookVersion;

  
  public function setWebhookVersion($webhookVersion)
  {
    $this->webhookVersion = $webhookVersion;
  }
  
  public function getWebhookVersion()
  {
    return $this->webhookVersion;
  }
}


class_alias(ConfigManagementBinauthzVersion::class, 'Google_Service_GKEHub_ConfigManagementBinauthzVersion');
