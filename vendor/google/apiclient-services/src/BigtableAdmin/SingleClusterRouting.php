<?php


namespace Google\Service\BigtableAdmin;

class SingleClusterRouting extends \Google\Model
{
  
  public $allowTransactionalWrites;
  
  public $clusterId;

  
  public function setAllowTransactionalWrites($allowTransactionalWrites)
  {
    $this->allowTransactionalWrites = $allowTransactionalWrites;
  }
  
  public function getAllowTransactionalWrites()
  {
    return $this->allowTransactionalWrites;
  }
  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
}


class_alias(SingleClusterRouting::class, 'Google_Service_BigtableAdmin_SingleClusterRouting');
