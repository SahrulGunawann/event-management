<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2EnvVarSource extends \Google\Model
{
  protected $secretKeyRefType = GoogleCloudRunV2SecretKeySelector::class;
  protected $secretKeyRefDataType = '';

  
  public function setSecretKeyRef(GoogleCloudRunV2SecretKeySelector $secretKeyRef)
  {
    $this->secretKeyRef = $secretKeyRef;
  }
  
  public function getSecretKeyRef()
  {
    return $this->secretKeyRef;
  }
}


class_alias(GoogleCloudRunV2EnvVarSource::class, 'Google_Service_CloudRun_GoogleCloudRunV2EnvVarSource');
