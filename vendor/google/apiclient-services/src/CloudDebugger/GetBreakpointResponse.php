<?php


namespace Google\Service\CloudDebugger;

class GetBreakpointResponse extends \Google\Model
{
  protected $breakpointType = Breakpoint::class;
  protected $breakpointDataType = '';

  
  public function setBreakpoint(Breakpoint $breakpoint)
  {
    $this->breakpoint = $breakpoint;
  }
  
  public function getBreakpoint()
  {
    return $this->breakpoint;
  }
}


class_alias(GetBreakpointResponse::class, 'Google_Service_CloudDebugger_GetBreakpointResponse');
