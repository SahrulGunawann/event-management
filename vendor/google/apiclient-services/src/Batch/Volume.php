<?php


namespace Google\Service\Batch;

class Volume extends \Google\Collection
{
  protected $collection_key = 'mountOptions';
  
  public $deviceName;
  protected $gcsType = GCS::class;
  protected $gcsDataType = '';
  
  public $mountOptions;
  
  public $mountPath;
  protected $nfsType = NFS::class;
  protected $nfsDataType = '';

  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
  
  public function setGcs(GCS $gcs)
  {
    $this->gcs = $gcs;
  }
  
  public function getGcs()
  {
    return $this->gcs;
  }
  
  public function setMountOptions($mountOptions)
  {
    $this->mountOptions = $mountOptions;
  }
  
  public function getMountOptions()
  {
    return $this->mountOptions;
  }
  
  public function setMountPath($mountPath)
  {
    $this->mountPath = $mountPath;
  }
  
  public function getMountPath()
  {
    return $this->mountPath;
  }
  
  public function setNfs(NFS $nfs)
  {
    $this->nfs = $nfs;
  }
  
  public function getNfs()
  {
    return $this->nfs;
  }
}


class_alias(Volume::class, 'Google_Service_Batch_Volume');
