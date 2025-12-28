<?php


namespace Google\Service\Batch;

class Barrier extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Barrier::class, 'Google_Service_Batch_Barrier');
