<?php


namespace Google\Service\CloudSearch;

class DoubleOperatorOptions extends \Google\Model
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


class_alias(DoubleOperatorOptions::class, 'Google_Service_CloudSearch_DoubleOperatorOptions');
