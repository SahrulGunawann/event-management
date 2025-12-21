<?php


namespace Google\Service\CloudLifeSciences;

class NFSMount extends \Google\Model
{
  
  public $target;

  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(NFSMount::class, 'Google_Service_CloudLifeSciences_NFSMount');
