<?php


namespace Google\Service\CloudDebugger;

class RegisterDebuggeeRequest extends \Google\Model
{
  protected $debuggeeType = Debuggee::class;
  protected $debuggeeDataType = '';

  
  public function setDebuggee(Debuggee $debuggee)
  {
    $this->debuggee = $debuggee;
  }
  
  public function getDebuggee()
  {
    return $this->debuggee;
  }
}


class_alias(RegisterDebuggeeRequest::class, 'Google_Service_CloudDebugger_RegisterDebuggeeRequest');
