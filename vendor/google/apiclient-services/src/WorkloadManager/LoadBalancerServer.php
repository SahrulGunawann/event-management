<?php


namespace Google\Service\WorkloadManager;

class LoadBalancerServer extends \Google\Model
{
  
  public $ip;
  
  public $vm;

  
  public function setIp($ip)
  {
    $this->ip = $ip;
  }
  
  public function getIp()
  {
    return $this->ip;
  }
  
  public function setVm($vm)
  {
    $this->vm = $vm;
  }
  
  public function getVm()
  {
    return $this->vm;
  }
}


class_alias(LoadBalancerServer::class, 'Google_Service_WorkloadManager_LoadBalancerServer');
