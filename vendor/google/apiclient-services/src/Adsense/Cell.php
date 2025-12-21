<?php


namespace Google\Service\Adsense;

class Cell extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Cell::class, 'Google_Service_Adsense_Cell');
