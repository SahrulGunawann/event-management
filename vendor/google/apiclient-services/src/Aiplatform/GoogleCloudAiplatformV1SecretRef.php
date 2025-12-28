<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SecretRef extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1SecretRef::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SecretRef');
