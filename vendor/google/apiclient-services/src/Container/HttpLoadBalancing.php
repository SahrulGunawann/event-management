<?php


namespace Google\Service\Container;

class HttpLoadBalancing extends \Google\Model
{
  
  public $disabled;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
}


class_alias(HttpLoadBalancing::class, 'Google_Service_Container_HttpLoadBalancing');
