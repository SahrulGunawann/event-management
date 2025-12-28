<?php


namespace Google\Service\Compute;

class BackendServiceHAPolicyLeaderNetworkEndpoint extends \Google\Model
{
  
  public $instance;

  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
}


class_alias(BackendServiceHAPolicyLeaderNetworkEndpoint::class, 'Google_Service_Compute_BackendServiceHAPolicyLeaderNetworkEndpoint');
