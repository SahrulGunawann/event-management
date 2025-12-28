<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Volume extends \Google\Model
{
  protected $cloudSqlInstanceType = GoogleCloudRunV2CloudSqlInstance::class;
  protected $cloudSqlInstanceDataType = '';
  protected $emptyDirType = GoogleCloudRunV2EmptyDirVolumeSource::class;
  protected $emptyDirDataType = '';
  protected $gcsType = GoogleCloudRunV2GCSVolumeSource::class;
  protected $gcsDataType = '';
  
  public $name;
  protected $nfsType = GoogleCloudRunV2NFSVolumeSource::class;
  protected $nfsDataType = '';
  protected $secretType = GoogleCloudRunV2SecretVolumeSource::class;
  protected $secretDataType = '';

  
  public function setCloudSqlInstance(GoogleCloudRunV2CloudSqlInstance $cloudSqlInstance)
  {
    $this->cloudSqlInstance = $cloudSqlInstance;
  }
  
  public function getCloudSqlInstance()
  {
    return $this->cloudSqlInstance;
  }
  
  public function setEmptyDir(GoogleCloudRunV2EmptyDirVolumeSource $emptyDir)
  {
    $this->emptyDir = $emptyDir;
  }
  
  public function getEmptyDir()
  {
    return $this->emptyDir;
  }
  
  public function setGcs(GoogleCloudRunV2GCSVolumeSource $gcs)
  {
    $this->gcs = $gcs;
  }
  
  public function getGcs()
  {
    return $this->gcs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNfs(GoogleCloudRunV2NFSVolumeSource $nfs)
  {
    $this->nfs = $nfs;
  }
  
  public function getNfs()
  {
    return $this->nfs;
  }
  
  public function setSecret(GoogleCloudRunV2SecretVolumeSource $secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(GoogleCloudRunV2Volume::class, 'Google_Service_CloudRun_GoogleCloudRunV2Volume');
