<?php


namespace Google\Service\CloudFunctions;

class SecretVolume extends \Google\Collection
{
  protected $collection_key = 'versions';
  
  public $mountPath;
  
  public $projectId;
  
  public $secret;
  protected $versionsType = SecretVersion::class;
  protected $versionsDataType = 'array';

  
  public function setMountPath($mountPath)
  {
    $this->mountPath = $mountPath;
  }
  
  public function getMountPath()
  {
    return $this->mountPath;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(SecretVolume::class, 'Google_Service_CloudFunctions_SecretVolume');
