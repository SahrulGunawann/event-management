<?php


namespace Google\Service\PubsubLite;

class ComputeHeadCursorRequest extends \Google\Model
{
  
  public $partition;

  
  public function setPartition($partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
}


class_alias(ComputeHeadCursorRequest::class, 'Google_Service_PubsubLite_ComputeHeadCursorRequest');
