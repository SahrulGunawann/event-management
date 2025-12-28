<?php


namespace Google\Service\Networkconnectivity;

class Migration extends \Google\Model
{
  
  public $source;
  
  public $target;

  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(Migration::class, 'Google_Service_Networkconnectivity_Migration');
