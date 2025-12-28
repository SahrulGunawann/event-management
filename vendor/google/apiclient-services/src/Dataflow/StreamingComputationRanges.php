<?php


namespace Google\Service\Dataflow;

class StreamingComputationRanges extends \Google\Collection
{
  protected $collection_key = 'rangeAssignments';
  
  public $computationId;
  protected $rangeAssignmentsType = KeyRangeDataDiskAssignment::class;
  protected $rangeAssignmentsDataType = 'array';

  
  public function setComputationId($computationId)
  {
    $this->computationId = $computationId;
  }
  
  public function getComputationId()
  {
    return $this->computationId;
  }
  
  public function setRangeAssignments($rangeAssignments)
  {
    $this->rangeAssignments = $rangeAssignments;
  }
  
  public function getRangeAssignments()
  {
    return $this->rangeAssignments;
  }
}


class_alias(StreamingComputationRanges::class, 'Google_Service_Dataflow_StreamingComputationRanges');
