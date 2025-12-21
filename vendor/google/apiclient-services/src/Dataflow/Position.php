<?php


namespace Google\Service\Dataflow;

class Position extends \Google\Model
{
  
  public $byteOffset;
  protected $concatPositionType = ConcatPosition::class;
  protected $concatPositionDataType = '';
  
  public $end;
  
  public $key;
  
  public $recordIndex;
  
  public $shufflePosition;

  
  public function setByteOffset($byteOffset)
  {
    $this->byteOffset = $byteOffset;
  }
  
  public function getByteOffset()
  {
    return $this->byteOffset;
  }
  
  public function setConcatPosition(ConcatPosition $concatPosition)
  {
    $this->concatPosition = $concatPosition;
  }
  
  public function getConcatPosition()
  {
    return $this->concatPosition;
  }
  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setRecordIndex($recordIndex)
  {
    $this->recordIndex = $recordIndex;
  }
  
  public function getRecordIndex()
  {
    return $this->recordIndex;
  }
  
  public function setShufflePosition($shufflePosition)
  {
    $this->shufflePosition = $shufflePosition;
  }
  
  public function getShufflePosition()
  {
    return $this->shufflePosition;
  }
}


class_alias(Position::class, 'Google_Service_Dataflow_Position');
