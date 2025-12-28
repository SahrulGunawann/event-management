<?php


namespace Google\Service\BigQueryReservation;

class MoveAssignmentRequest extends \Google\Model
{
  
  public $assignmentId;
  
  public $destinationId;

  
  public function setAssignmentId($assignmentId)
  {
    $this->assignmentId = $assignmentId;
  }
  
  public function getAssignmentId()
  {
    return $this->assignmentId;
  }
  
  public function setDestinationId($destinationId)
  {
    $this->destinationId = $destinationId;
  }
  
  public function getDestinationId()
  {
    return $this->destinationId;
  }
}


class_alias(MoveAssignmentRequest::class, 'Google_Service_BigQueryReservation_MoveAssignmentRequest');
