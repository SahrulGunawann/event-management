<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2SecretKeySelector extends \Google\Model
{
  
  public $secret;
  
  public $version;

  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudRunV2SecretKeySelector::class, 'Google_Service_CloudRun_GoogleCloudRunV2SecretKeySelector');
