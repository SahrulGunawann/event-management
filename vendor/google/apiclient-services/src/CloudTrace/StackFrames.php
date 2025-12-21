<?php


namespace Google\Service\CloudTrace;

class StackFrames extends \Google\Collection
{
  protected $collection_key = 'frame';
  
  public $droppedFramesCount;
  protected $frameType = StackFrame::class;
  protected $frameDataType = 'array';

  
  public function setDroppedFramesCount($droppedFramesCount)
  {
    $this->droppedFramesCount = $droppedFramesCount;
  }
  
  public function getDroppedFramesCount()
  {
    return $this->droppedFramesCount;
  }
  
  public function setFrame($frame)
  {
    $this->frame = $frame;
  }
  
  public function getFrame()
  {
    return $this->frame;
  }
}


class_alias(StackFrames::class, 'Google_Service_CloudTrace_StackFrames');
