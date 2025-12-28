<?php


namespace Google\Service\TPU;

class GuestAttributes extends \Google\Model
{
  
  public $queryPath;
  protected $queryValueType = GuestAttributesValue::class;
  protected $queryValueDataType = '';

  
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
}


class_alias(GuestAttributes::class, 'Google_Service_TPU_GuestAttributes');
