<?php


namespace Google\Service\PubsubLite;

class ComputeMessageStatsRequest extends \Google\Model
{
  protected $endCursorType = Cursor::class;
  protected $endCursorDataType = '';
  
  public $partition;
  protected $startCursorType = Cursor::class;
  protected $startCursorDataType = '';

  
  public function setEndCursor(Cursor $endCursor)
  {
    $this->endCursor = $endCursor;
  }
  
  public function getEndCursor()
  {
    return $this->endCursor;
  }
  
  public function setPartition($partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
  
  public function setStartCursor(Cursor $startCursor)
  {
    $this->startCursor = $startCursor;
  }
  
  public function getStartCursor()
  {
    return $this->startCursor;
  }
}


class_alias(ComputeMessageStatsRequest::class, 'Google_Service_PubsubLite_ComputeMessageStatsRequest');
