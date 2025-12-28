<?php


namespace Google\Service\CloudDebugger;

class ListActiveBreakpointsResponse extends \Google\Collection
{
  protected $collection_key = 'breakpoints';
  protected $breakpointsType = Breakpoint::class;
  protected $breakpointsDataType = 'array';
  
  public $nextWaitToken;
  
  public $waitExpired;

  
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
  
  public function setWaitExpired($waitExpired)
  {
    $this->waitExpired = $waitExpired;
  }
  
  public function getWaitExpired()
  {
    return $this->waitExpired;
  }
}


class_alias(ListActiveBreakpointsResponse::class, 'Google_Service_CloudDebugger_ListActiveBreakpointsResponse');
