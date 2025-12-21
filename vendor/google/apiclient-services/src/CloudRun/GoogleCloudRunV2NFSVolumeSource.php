<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2NFSVolumeSource extends \Google\Model
{
  
  public $path;
  
  public $readOnly;
  
  public $server;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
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


class_alias(GoogleCloudRunV2NFSVolumeSource::class, 'Google_Service_CloudRun_GoogleCloudRunV2NFSVolumeSource');
