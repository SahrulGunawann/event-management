<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CreateStoredInfoTypeRequest extends \Google\Model
{
  protected $configType = GooglePrivacyDlpV2StoredInfoTypeConfig::class;
  protected $configDataType = '';
  
  public $locationId;
  
  public $storedInfoTypeId;

  
  public function setConfig(GooglePrivacyDlpV2StoredInfoTypeConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setStoredInfoTypeId($storedInfoTypeId)
  {
    $this->storedInfoTypeId = $storedInfoTypeId;
  }
  
  public function getStoredInfoTypeId()
  {
    return $this->storedInfoTypeId;
  }
}


class_alias(GooglePrivacyDlpV2CreateStoredInfoTypeRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2CreateStoredInfoTypeRequest');
