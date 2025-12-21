<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1DefineNetworkRequest extends \Google\Collection
{
  protected $collection_key = 'settings';
  
  public $name;
  protected $settingsType = GoogleChromePolicyV1NetworkSetting::class;
  protected $settingsDataType = 'array';
  
  public $targetResource;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleChromePolicyV1DefineNetworkRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1DefineNetworkRequest');
