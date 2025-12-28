<?php


namespace Google\Service\CloudSearch;

class TextOperatorOptions extends \Google\Model
{
  
  public $exactMatchWithOperator;
  
  public $operatorName;

  
  public function setExactMatchWithOperator($exactMatchWithOperator)
  {
    $this->exactMatchWithOperator = $exactMatchWithOperator;
  }
  
  public function getExactMatchWithOperator()
  {
    return $this->exactMatchWithOperator;
  }
  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
}


class_alias(TextOperatorOptions::class, 'Google_Service_CloudSearch_TextOperatorOptions');
