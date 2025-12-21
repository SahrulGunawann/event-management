<?php


namespace Google\Service\Parallelstore;

class DestinationParallelstore extends \Google\Model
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


class_alias(DestinationParallelstore::class, 'Google_Service_Parallelstore_DestinationParallelstore');
