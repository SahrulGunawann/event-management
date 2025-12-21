<?php


namespace Google\Service\DataTransfer;

class ApplicationTransferParam extends \Google\Collection
{
  protected $collection_key = 'value';
  
  public $key;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(ApplicationTransferParam::class, 'Google_Service_DataTransfer_ApplicationTransferParam');
