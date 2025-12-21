<?php


namespace Google\Service\Spanner;

class MoveOutEvent extends \Google\Model
{
  
  public $destinationPartitionToken;

  
  public function setDestinationPartitionToken($destinationPartitionToken)
  {
    $this->destinationPartitionToken = $destinationPartitionToken;
  }
  
  public function getDestinationPartitionToken()
  {
    return $this->destinationPartitionToken;
  }
}


class_alias(MoveOutEvent::class, 'Google_Service_Spanner_MoveOutEvent');
