<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1DefineCertificateResponse extends \Google\Collection
{
  protected $collection_key = 'settings';
  
  public $networkId;
  protected $settingsType = GoogleChromePolicyV1NetworkSetting::class;
  protected $settingsDataType = 'array';
  
  public $targetResource;

  
  public function setNetworkId($networkId)
  {
    $this->networkId = $networkId;
  }
  
  public function getNetworkId()
  {
    return $this->networkId;
  }
  
  public function setSettings($settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
  
  public function setTargetResource($targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
  }
}


class_alias(GoogleChromePolicyV1DefineCertificateResponse::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1DefineCertificateResponse');
