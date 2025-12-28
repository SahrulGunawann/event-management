<?php


namespace Google\Service\CloudTrace;

class TruncatableString extends \Google\Model
{
  
  public $truncatedByteCount;
  
  public $value;

  
  public function setTruncatedByteCount($truncatedByteCount)
  {
    $this->truncatedByteCount = $truncatedByteCount;
  }
  
  public function getTruncatedByteCount()
  {
    return $this->truncatedByteCount;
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


class_alias(TruncatableString::class, 'Google_Service_CloudTrace_TruncatableString');
