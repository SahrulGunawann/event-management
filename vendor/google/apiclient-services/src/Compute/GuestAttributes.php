<?php


namespace Google\Service\Compute;

class GuestAttributes extends \Google\Model
{
  
  public $kind;
  
  public $queryPath;
  protected $queryValueType = GuestAttributesValue::class;
  protected $queryValueDataType = '';
  
  public $selfLink;
  
  public $variableKey;
  
  public $variableValue;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setQueryPath($queryPath)
  {
    $this->queryPath = $queryPath;
  }
  
  public function getQueryPath()
  {
    return $this->queryPath;
  }
  
  public function setQueryValue(GuestAttributesValue $queryValue)
  {
    $this->queryValue = $queryValue;
  }
  
  public function getQueryValue()
  {
    return $this->queryValue;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setVariableKey($variableKey)
  {
    $this->variableKey = $variableKey;
  }
  
  public function getVariableKey()
  {
    return $this->variableKey;
  }
  
  public function setVariableValue($variableValue)
  {
    $this->variableValue = $variableValue;
  }
  
  public function getVariableValue()
  {
    return $this->variableValue;
  }
}


class_alias(GuestAttributes::class, 'Google_Service_Compute_GuestAttributes');
