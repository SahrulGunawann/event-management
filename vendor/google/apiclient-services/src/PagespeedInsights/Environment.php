<?php


namespace Google\Service\PagespeedInsights;

class Environment extends \Google\Model
{
  
  public $benchmarkIndex;
  
  public $credits;
  
  public $hostUserAgent;
  
  public $networkUserAgent;

  public function setBenchmarkIndex($benchmarkIndex)
  {
    $this->benchmarkIndex = $benchmarkIndex;
  }
  public function getBenchmarkIndex()
  {
    return $this->benchmarkIndex;
  }
  
  public function setCredits($credits)
  {
    $this->credits = $credits;
  }
  
  public function getCredits()
  {
    return $this->credits;
  }
  
  public function setHostUserAgent($hostUserAgent)
  {
    $this->hostUserAgent = $hostUserAgent;
  }
  
  public function getHostUserAgent()
  {
    return $this->hostUserAgent;
  }
  
  public function setNetworkUserAgent($networkUserAgent)
  {
    $this->networkUserAgent = $networkUserAgent;
  }
  
  public function getNetworkUserAgent()
  {
    return $this->networkUserAgent;
  }
}


class_alias(Environment::class, 'Google_Service_PagespeedInsights_Environment');
