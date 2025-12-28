<?php


namespace Google\Service\CloudDebugger;

class SetBreakpointResponse extends \Google\Model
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


class_alias(SetBreakpointResponse::class, 'Google_Service_CloudDebugger_SetBreakpointResponse');
