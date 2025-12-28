<?php


namespace Google\Service\Genomics;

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


class_alias(NFSMount::class, 'Google_Service_Genomics_NFSMount');
