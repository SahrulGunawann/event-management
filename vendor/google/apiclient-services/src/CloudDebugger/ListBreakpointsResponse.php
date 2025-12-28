<?php


namespace Google\Service\CloudDebugger;

class ListBreakpointsResponse extends \Google\Collection
{
  protected $collection_key = 'breakpoints';
  protected $breakpointsType = Breakpoint::class;
  protected $breakpointsDataType = 'array';
  
  public $nextWaitToken;

  
  public function setBreakpoints($breakpoints)
  {
    $this->breakpoints = $breakpoints;
  }
  
  public function getBreakpoints()
  {
    return $this->breakpoints;
  }
  
  public function setNextWaitToken($nextWaitToken)
  {
    $this->nextWaitToken = $nextWaitToken;
  }
  
  public function getNextWaitToken()
  {
    return $this->nextWaitToken;
  }
}


class_alias(ListBreakpointsResponse::class, 'Google_Service_CloudDebugger_ListBreakpointsResponse');
