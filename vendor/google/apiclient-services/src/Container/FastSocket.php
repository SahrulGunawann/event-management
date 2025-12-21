<?php


namespace Google\Service\Container;

class FastSocket extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(FastSocket::class, 'Google_Service_Container_FastSocket');
