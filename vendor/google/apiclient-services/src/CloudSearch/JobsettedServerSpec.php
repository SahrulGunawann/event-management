<?php


namespace Google\Service\CloudSearch;

class JobsettedServerSpec extends \Google\Model
{
  
  public $portName;
  
  public $serverName;

  
  public function setPortName($portName)
  {
    $this->portName = $portName;
  }
  
  public function getPortName()
  {
    return $this->portName;
  }
  
  public function setServerName($serverName)
  {
    $this->serverName = $serverName;
  }
  
  public function getServerName()
  {
    return $this->serverName;
  }
}


class_alias(JobsettedServerSpec::class, 'Google_Service_CloudSearch_JobsettedServerSpec');
