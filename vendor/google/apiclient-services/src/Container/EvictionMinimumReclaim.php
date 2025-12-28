<?php


namespace Google\Service\Container;

class EvictionMinimumReclaim extends \Google\Model
{
  
  public $imagefsAvailable;
  
  public $imagefsInodesFree;
  
  public $memoryAvailable;
  
  public $nodefsAvailable;
  
  public $nodefsInodesFree;
  
  public $pidAvailable;

  
  public function setImagefsAvailable($imagefsAvailable)
  {
    $this->imagefsAvailable = $imagefsAvailable;
  }
  
  public function getImagefsAvailable()
  {
    return $this->imagefsAvailable;
  }
  
  public function setImagefsInodesFree($imagefsInodesFree)
  {
    $this->imagefsInodesFree = $imagefsInodesFree;
  }
  
  public function getImagefsInodesFree()
  {
    return $this->imagefsInodesFree;
  }
  
  public function setMemoryAvailable($memoryAvailable)
  {
    $this->memoryAvailable = $memoryAvailable;
  }
  
  public function getMemoryAvailable()
  {
    return $this->memoryAvailable;
  }
  
  public function setNodefsAvailable($nodefsAvailable)
  {
    $this->nodefsAvailable = $nodefsAvailable;
  }
  
  public function getNodefsAvailable()
  {
    return $this->nodefsAvailable;
  }
  
  public function setNodefsInodesFree($nodefsInodesFree)
  {
    $this->nodefsInodesFree = $nodefsInodesFree;
  }
  
  public function getNodefsInodesFree()
  {
    return $this->nodefsInodesFree;
  }
  
  public function setPidAvailable($pidAvailable)
  {
    $this->pidAvailable = $pidAvailable;
  }
  
  public function getPidAvailable()
  {
    return $this->pidAvailable;
  }
}


class_alias(EvictionMinimumReclaim::class, 'Google_Service_Container_EvictionMinimumReclaim');
