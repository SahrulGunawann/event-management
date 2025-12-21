<?php


namespace Google\Service\Baremetalsolution;

class LunRange extends \Google\Model
{
  
  public $quantity;
  
  public $sizeGb;

  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
}


class_alias(LunRange::class, 'Google_Service_Baremetalsolution_LunRange');
