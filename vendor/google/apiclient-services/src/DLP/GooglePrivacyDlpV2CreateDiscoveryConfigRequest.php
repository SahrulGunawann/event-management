<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CreateDiscoveryConfigRequest extends \Google\Model
{
  
  public $configId;
  protected $discoveryConfigType = GooglePrivacyDlpV2DiscoveryConfig::class;
  protected $discoveryConfigDataType = '';

  
  public function setConfigId($configId)
  {
    $this->configId = $configId;
  }
  
  public function getConfigId()
  {
    return $this->configId;
  }
  
  public function setDiscoveryConfig(GooglePrivacyDlpV2DiscoveryConfig $discoveryConfig)
  {
    $this->discoveryConfig = $discoveryConfig;
  }
  
  public function getDiscoveryConfig()
  {
    return $this->discoveryConfig;
  }
}


class_alias(GooglePrivacyDlpV2CreateDiscoveryConfigRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2CreateDiscoveryConfigRequest');
