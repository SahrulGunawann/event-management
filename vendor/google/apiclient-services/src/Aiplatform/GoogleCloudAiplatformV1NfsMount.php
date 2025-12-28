<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NfsMount extends \Google\Model
{
  
  public $mountPoint;
  
  public $path;
  
  public $server;

  
  public function setMountPoint($mountPoint)
  {
    $this->mountPoint = $mountPoint;
  }
  
  public function getMountPoint()
  {
    return $this->mountPoint;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setServer($server)
  {
    $this->server = $server;
  }
  
  public function getServer()
  {
    return $this->server;
  }
}


class_alias(GoogleCloudAiplatformV1NfsMount::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NfsMount');
