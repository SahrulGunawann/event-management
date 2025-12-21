<?php


namespace Google\Service\Batch;

class NFS extends \Google\Model
{
  
  public $remotePath;
  
  public $server;

  
  public function setRemotePath($remotePath)
  {
    $this->remotePath = $remotePath;
  }
  
  public function getRemotePath()
  {
    return $this->remotePath;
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


class_alias(NFS::class, 'Google_Service_Batch_NFS');
