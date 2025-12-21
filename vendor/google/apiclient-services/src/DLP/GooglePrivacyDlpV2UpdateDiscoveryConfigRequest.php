<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2UpdateDiscoveryConfigRequest extends \Google\Model
{
  protected $discoveryConfigType = GooglePrivacyDlpV2DiscoveryConfig::class;
  protected $discoveryConfigDataType = '';
  
  public $updateMask;

  
  public function setDiscoveryConfig(GooglePrivacyDlpV2DiscoveryConfig $discoveryConfig)
  {
    $this->discoveryConfig = $discoveryConfig;
  }
  
  public function getDiscoveryConfig()
  {
    return $this->discoveryConfig;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GooglePrivacyDlpV2UpdateDiscoveryConfigRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2UpdateDiscoveryConfigRequest');
