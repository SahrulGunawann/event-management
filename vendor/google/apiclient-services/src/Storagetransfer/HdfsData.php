<?php


namespace Google\Service\Storagetransfer;

class HdfsData extends \Google\Model
{
  
  public $path;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(HdfsData::class, 'Google_Service_Storagetransfer_HdfsData');
