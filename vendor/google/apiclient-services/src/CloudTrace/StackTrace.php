<?php


namespace Google\Service\CloudTrace;

class StackTrace extends \Google\Model
{
  protected $stackFramesType = StackFrames::class;
  protected $stackFramesDataType = '';
  
  public $stackTraceHashId;

  
  public function setStackFrames(StackFrames $stackFrames)
  {
    $this->stackFrames = $stackFrames;
  }
  
  public function getStackFrames()
  {
    return $this->stackFrames;
  }
  
  public function setStackTraceHashId($stackTraceHashId)
  {
    $this->stackTraceHashId = $stackTraceHashId;
  }
  
  public function getStackTraceHashId()
  {
    return $this->stackTraceHashId;
  }
}


class_alias(StackTrace::class, 'Google_Service_CloudTrace_StackTrace');
