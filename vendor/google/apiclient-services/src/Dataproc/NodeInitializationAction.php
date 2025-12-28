<?php


namespace Google\Service\Dataproc;

class NodeInitializationAction extends \Google\Model
{
  
  public $executableFile;
  
  public $executionTimeout;

  
  public function setExecutableFile($executableFile)
  {
    $this->executableFile = $executableFile;
  }
  
  public function getExecutableFile()
  {
    return $this->executableFile;
  }
  
  public function setExecutionTimeout($executionTimeout)
  {
    $this->executionTimeout = $executionTimeout;
  }
  
  public function getExecutionTimeout()
  {
    return $this->executionTimeout;
  }
}


class_alias(NodeInitializationAction::class, 'Google_Service_Dataproc_NodeInitializationAction');
