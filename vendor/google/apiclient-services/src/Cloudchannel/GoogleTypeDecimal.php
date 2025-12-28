<?php


namespace Google\Service\Cloudchannel;

class GoogleTypeDecimal extends \Google\Model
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


class_alias(GoogleTypeDecimal::class, 'Google_Service_Cloudchannel_GoogleTypeDecimal');
