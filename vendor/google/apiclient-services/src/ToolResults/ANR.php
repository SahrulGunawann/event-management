<?php


namespace Google\Service\ToolResults;

class ANR extends \Google\Model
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


class_alias(ANR::class, 'Google_Service_ToolResults_ANR');
