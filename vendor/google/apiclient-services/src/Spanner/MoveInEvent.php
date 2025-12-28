<?php


namespace Google\Service\Spanner;

class MoveInEvent extends \Google\Model
{
  
  public $sourcePartitionToken;

  
  public function setSourcePartitionToken($sourcePartitionToken)
  {
    $this->sourcePartitionToken = $sourcePartitionToken;
  }
  
  public function getSourcePartitionToken()
  {
    return $this->sourcePartitionToken;
  }
}


class_alias(MoveInEvent::class, 'Google_Service_Spanner_MoveInEvent');
