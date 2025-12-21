<?php


namespace Google\Service\Datapipelines;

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


class_alias(GoogleTypeDecimal::class, 'Google_Service_Datapipelines_GoogleTypeDecimal');
