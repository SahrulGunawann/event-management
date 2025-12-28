<?php


namespace Google\Service\CloudAlloyDBAdmin;

class QuantityBasedRetention extends \Google\Model
{
  
  public $count;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
}


class_alias(QuantityBasedRetention::class, 'Google_Service_CloudAlloyDBAdmin_QuantityBasedRetention');
