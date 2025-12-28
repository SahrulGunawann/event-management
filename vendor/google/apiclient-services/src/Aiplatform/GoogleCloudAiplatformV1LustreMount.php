<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1LustreMount extends \Google\Model
{
  
  public $filesystem;
  
  public $instanceIp;
  
  public $mountPoint;
  
  public $volumeHandle;

  
  public function setFilesystem($filesystem)
  {
    $this->filesystem = $filesystem;
  }
  
  public function getFilesystem()
  {
    return $this->filesystem;
  }
  
  public function setInstanceIp($instanceIp)
  {
    $this->instanceIp = $instanceIp;
  }
  
  public function getInstanceIp()
  {
    return $this->instanceIp;
  }
  
  public function setMountPoint($mountPoint)
  {
    $this->mountPoint = $mountPoint;
  }
  
  public function getMountPoint()
  {
    return $this->mountPoint;
  }
  
  public function setVolumeHandle($volumeHandle)
  {
    $this->volumeHandle = $volumeHandle;
  }
  
  public function getVolumeHandle()
  {
    return $this->volumeHandle;
  }
}


class_alias(GoogleCloudAiplatformV1LustreMount::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1LustreMount');
