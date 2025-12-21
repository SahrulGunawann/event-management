<?php


namespace Google\Service\Spanner;

class Partition extends \Google\Model
{
  
  public $partitionToken;

  
  public function setPartitionToken($partitionToken)
  {
    $this->partitionToken = $partitionToken;
  }
  
  public function getPartitionToken()
  {
    return $this->partitionToken;
  }
}


class_alias(Partition::class, 'Google_Service_Spanner_Partition');
