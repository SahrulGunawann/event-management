<?php


namespace Google\Service\ToolResults;

class Any extends \Google\Model
{
  
  public $typeUrl;
  
  public $value;

  
  public function setTypeUrl($typeUrl)
  {
    $this->typeUrl = $typeUrl;
  }
  
  public function getTypeUrl()
  {
    return $this->typeUrl;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Any::class, 'Google_Service_ToolResults_Any');
