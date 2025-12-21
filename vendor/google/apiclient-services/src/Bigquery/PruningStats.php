<?php


namespace Google\Service\Bigquery;

class PruningStats extends \Google\Model
{
  
  public $postCmetaPruningParallelInputCount;
  
  public $postCmetaPruningPartitionCount;
  
  public $preCmetaPruningParallelInputCount;

  
  public function setPostCmetaPruningParallelInputCount($postCmetaPruningParallelInputCount)
  {
    $this->postCmetaPruningParallelInputCount = $postCmetaPruningParallelInputCount;
  }
  
  public function getPostCmetaPruningParallelInputCount()
  {
    return $this->postCmetaPruningParallelInputCount;
  }
  
  public function setPostCmetaPruningPartitionCount($postCmetaPruningPartitionCount)
  {
    $this->postCmetaPruningPartitionCount = $postCmetaPruningPartitionCount;
  }
  
  public function getPostCmetaPruningPartitionCount()
  {
    return $this->postCmetaPruningPartitionCount;
  }
  
  public function setPreCmetaPruningParallelInputCount($preCmetaPruningParallelInputCount)
  {
    $this->preCmetaPruningParallelInputCount = $preCmetaPruningParallelInputCount;
  }
  
  public function getPreCmetaPruningParallelInputCount()
  {
    return $this->preCmetaPruningParallelInputCount;
  }
}


class_alias(PruningStats::class, 'Google_Service_Bigquery_PruningStats');
