<?php


namespace Google\Service\AppHub;

class Identity extends \Google\Model
{
  
  public $principal;

  
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
}


class_alias(Identity::class, 'Google_Service_AppHub_Identity');
