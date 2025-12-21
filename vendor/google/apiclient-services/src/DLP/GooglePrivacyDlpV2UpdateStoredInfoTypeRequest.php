<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2UpdateStoredInfoTypeRequest extends \Google\Model
{
  protected $configType = GooglePrivacyDlpV2StoredInfoTypeConfig::class;
  protected $configDataType = '';
  
  public $updateMask;

  
  public function setConfig(GooglePrivacyDlpV2StoredInfoTypeConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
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


class_alias(GooglePrivacyDlpV2UpdateStoredInfoTypeRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2UpdateStoredInfoTypeRequest');
