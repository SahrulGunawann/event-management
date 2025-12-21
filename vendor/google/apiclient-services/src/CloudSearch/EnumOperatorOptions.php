<?php


namespace Google\Service\CloudSearch;

class EnumOperatorOptions extends \Google\Model
{
  
  public $operatorName;

  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
}


class_alias(EnumOperatorOptions::class, 'Google_Service_CloudSearch_EnumOperatorOptions');
