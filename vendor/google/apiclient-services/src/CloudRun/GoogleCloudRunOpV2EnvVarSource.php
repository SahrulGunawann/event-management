<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2EnvVarSource extends \Google\Model
{
  protected $secretKeyRefType = GoogleCloudRunOpV2SecretKeySelector::class;
  protected $secretKeyRefDataType = '';

  
  public function setSecretKeyRef(GoogleCloudRunOpV2SecretKeySelector $secretKeyRef)
  {
    $this->secretKeyRef = $secretKeyRef;
  }
  
  public function getSecretKeyRef()
  {
    return $this->secretKeyRef;
  }
}


class_alias(GoogleCloudRunOpV2EnvVarSource::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2EnvVarSource');
