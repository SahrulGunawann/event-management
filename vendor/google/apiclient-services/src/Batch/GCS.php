<?php


namespace Google\Service\Batch;

class GCS extends \Google\Model
{
  
  public $remotePath;

  
  public function setRemotePath($remotePath)
  {
    $this->remotePath = $remotePath;
  }
  
  public function getRemotePath()
  {
    return $this->remotePath;
  }
}


class_alias(GCS::class, 'Google_Service_Batch_GCS');
