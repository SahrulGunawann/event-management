<?php


namespace Google\Service\ToolResults;

class StackTrace extends \Google\Model
{
  
  public $exception;

  
  public function setException($exception)
  {
    $this->exception = $exception;
  }
  
  public function getException()
  {
    return $this->exception;
  }
}


class_alias(StackTrace::class, 'Google_Service_ToolResults_StackTrace');
