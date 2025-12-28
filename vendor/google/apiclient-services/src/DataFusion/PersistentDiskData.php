<?php


namespace Google\Service\DataFusion;

class PersistentDiskData extends \Google\Collection
{
  protected $collection_key = 'gcsBucketNames';
  
  public $cfsRoots;
  
  public $gcsBucketNames;

  
  public function setCfsRoots($cfsRoots)
  {
    $this->cfsRoots = $cfsRoots;
  }
  
  public function getCfsRoots()
  {
    return $this->cfsRoots;
  }
  
  public function setGcsBucketNames($gcsBucketNames)
  {
    $this->gcsBucketNames = $gcsBucketNames;
  }
  
  public function getGcsBucketNames()
  {
    return $this->gcsBucketNames;
  }
}


class_alias(PersistentDiskData::class, 'Google_Service_DataFusion_PersistentDiskData');
