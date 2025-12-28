<?php


namespace Google\Service\CloudSearch;

class BooleanOperatorOptions extends \Google\Model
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


class_alias(BooleanOperatorOptions::class, 'Google_Service_CloudSearch_BooleanOperatorOptions');
