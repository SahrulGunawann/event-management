<?php


namespace Google\Service\ShoppingContent;

class DatafeedStatusExample extends \Google\Model
{
  
  public $itemId;
  
  public $lineNumber;
  
  public $value;

  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setLineNumber($lineNumber)
  {
    $this->lineNumber = $lineNumber;
  }
  
  public function getLineNumber()
  {
    return $this->lineNumber;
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


class_alias(DatafeedStatusExample::class, 'Google_Service_ShoppingContent_DatafeedStatusExample');
