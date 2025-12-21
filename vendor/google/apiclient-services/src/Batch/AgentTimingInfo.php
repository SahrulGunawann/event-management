<?php


namespace Google\Service\Batch;

class AgentTimingInfo extends \Google\Model
{
  
  public $agentStartupTime;
  
  public $bootTime;
  
  public $scriptStartupTime;

  
  public function setAgentStartupTime($agentStartupTime)
  {
    $this->agentStartupTime = $agentStartupTime;
  }
  
  public function getAgentStartupTime()
  {
    return $this->agentStartupTime;
  }
  
  public function setBootTime($bootTime)
  {
    $this->bootTime = $bootTime;
  }
  
  public function getBootTime()
  {
    return $this->bootTime;
  }
  
  public function setScriptStartupTime($scriptStartupTime)
  {
    $this->scriptStartupTime = $scriptStartupTime;
  }
  
  public function getScriptStartupTime()
  {
    return $this->scriptStartupTime;
  }
}


class_alias(AgentTimingInfo::class, 'Google_Service_Batch_AgentTimingInfo');
