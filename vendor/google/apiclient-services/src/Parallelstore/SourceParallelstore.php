<?php


namespace Google\Service\Parallelstore;

class SourceParallelstore extends \Google\Model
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


class_alias(SourceParallelstore::class, 'Google_Service_Parallelstore_SourceParallelstore');
