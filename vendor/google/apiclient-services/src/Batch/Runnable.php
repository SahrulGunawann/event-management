<?php


namespace Google\Service\Batch;

class Runnable extends \Google\Model
{
  
  public $alwaysRun;
  
  public $background;
  protected $barrierType = Barrier::class;
  protected $barrierDataType = '';
  protected $containerType = Container::class;
  protected $containerDataType = '';
  
  public $displayName;
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';
  
  public $ignoreExitStatus;
  
  public $labels;
  protected $scriptType = Script::class;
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
  
  public function setBarrier(Barrier $barrier)
  {
    $this->barrier = $barrier;
  }
  
  public function getBarrier()
  {
    return $this->barrier;
  }
  
  public function setContainer(Container $container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvironment(Environment $environment)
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
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setScript(Script $script)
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


class_alias(Runnable::class, 'Google_Service_Batch_Runnable');
