<?php


namespace Google\Service\CloudDebugger;

class RegisterDebuggeeResponse extends \Google\Model
{
  
  public $agentId;
  protected $debuggeeType = Debuggee::class;
  protected $debuggeeDataType = '';

  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setDebuggee(Debuggee $debuggee)
  {
    $this->debuggee = $debuggee;
  }
  
  public function getDebuggee()
  {
    return $this->debuggee;
  }
}


class_alias(RegisterDebuggeeResponse::class, 'Google_Service_CloudDebugger_RegisterDebuggeeResponse');
