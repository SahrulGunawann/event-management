<?php


namespace Google\Service\CloudWorkstations;

class Accelerator extends \Google\Model
{
  
  public $count;
  
  public $type;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Accelerator::class, 'Google_Service_CloudWorkstations_Accelerator');
