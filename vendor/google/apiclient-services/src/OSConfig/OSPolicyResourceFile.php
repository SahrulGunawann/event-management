<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceFile extends \Google\Model
{
  
  public $allowInsecure;
  protected $gcsType = OSPolicyResourceFileGcs::class;
  protected $gcsDataType = '';
  
  public $localPath;
  protected $remoteType = OSPolicyResourceFileRemote::class;
  protected $remoteDataType = '';

  
  public function setAllowInsecure($allowInsecure)
  {
    $this->allowInsecure = $allowInsecure;
  }
  
  public function getAllowInsecure()
  {
    return $this->allowInsecure;
  }
  
  public function setGcs(OSPolicyResourceFileGcs $gcs)
  {
    $this->gcs = $gcs;
  }
  
  public function getGcs()
  {
    return $this->gcs;
  }
  
  public function setLocalPath($localPath)
  {
    $this->localPath = $localPath;
  }
  
  public function getLocalPath()
  {
    return $this->localPath;
  }
  
  public function setRemote(OSPolicyResourceFileRemote $remote)
  {
    $this->remote = $remote;
  }
  
  public function getRemote()
  {
    return $this->remote;
  }
}


class_alias(OSPolicyResourceFile::class, 'Google_Service_OSConfig_OSPolicyResourceFile');
