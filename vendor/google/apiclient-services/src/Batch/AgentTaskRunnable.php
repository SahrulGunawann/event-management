<?php


namespace Google\Service\Batch;

class AgentTaskRunnable extends \Google\Model
{
  
  public $alwaysRun;
  
  public $background;
  protected $containerType = AgentContainer::class;
  protected $containerDataType = '';
  protected $environmentType = AgentEnvironment::class;
  protected $environmentDataType = '';
  
  public $ignoreExitStatus;
  protected $scriptType = AgentScript::class;
  protected $scriptDataType = '';
  
  public $timeout;

  
  public function setAlwaysRun($alwaysRun)
  {
    $this->alwaysRun = $alwaysRun;
  }
  
  public function getAlwaysRun()
  {
    return $this->alwaysRun;
  }
  
  public function setBackground($background)
  {
    $this->background = $background;
  }
  
  public function getBackground()
  {
    return $this->background;
  }
  
  public function setContainer(AgentContainer $container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setEnvironment(AgentEnvironment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setIgnoreExitStatus($ignoreExitStatus)
  {
    $this->ignoreExitStatus = $ignoreExitStatus;
  }
  
  public function getIgnoreExitStatus()
  {
    return $this->ignoreExitStatus;
  }
  
  public function setScript(AgentScript $script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(AgentTaskRunnable::class, 'Google_Service_Batch_AgentTaskRunnable');
