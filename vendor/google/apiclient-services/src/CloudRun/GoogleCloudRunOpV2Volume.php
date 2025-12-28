<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2Volume extends \Google\Model
{
  protected $cloudSqlInstanceType = GoogleCloudRunOpV2CloudSqlInstance::class;
  protected $cloudSqlInstanceDataType = '';
  
  public $name;
  protected $secretType = GoogleCloudRunOpV2SecretVolumeSource::class;
  protected $secretDataType = '';

  
  public function setCloudSqlInstance(GoogleCloudRunOpV2CloudSqlInstance $cloudSqlInstance)
  {
    $this->cloudSqlInstance = $cloudSqlInstance;
  }
  
  public function getCloudSqlInstance()
  {
    return $this->cloudSqlInstance;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecret(GoogleCloudRunOpV2SecretVolumeSource $secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(GoogleCloudRunOpV2Volume::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2Volume');
