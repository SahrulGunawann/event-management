<?php


namespace Google\Service\PubsubLite;

class ComputeTimeCursorRequest extends \Google\Model
{
  
  public $partition;
  protected $targetType = TimeTarget::class;
  protected $targetDataType = '';

  
  public function setPartition($partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
  
  public function setTarget(TimeTarget $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(ComputeTimeCursorRequest::class, 'Google_Service_PubsubLite_ComputeTimeCursorRequest');
