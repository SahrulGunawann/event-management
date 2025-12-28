<?php


namespace Google\Service\ToolResults;

class FatalException extends \Google\Model
{
  protected $stackTraceType = StackTrace::class;
  protected $stackTraceDataType = '';

  
  public function setStackTrace(StackTrace $stackTrace)
  {
    $this->stackTrace = $stackTrace;
  }
  
  public function getStackTrace()
  {
    return $this->stackTrace;
  }
}


class_alias(FatalException::class, 'Google_Service_ToolResults_FatalException');
