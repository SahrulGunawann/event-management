<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ManageAddonConfigRequest extends \Google\Model
{
  protected $configType = GoogleCloudApihubV1AddonConfig::class;
  protected $configDataType = '';

  
  public function setConfig(GoogleCloudApihubV1AddonConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(GoogleCloudApihubV1ManageAddonConfigRequest::class, 'Google_Service_APIhub_GoogleCloudApihubV1ManageAddonConfigRequest');
