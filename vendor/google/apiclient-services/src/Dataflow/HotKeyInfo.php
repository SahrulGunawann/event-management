<?php


namespace Google\Service\Dataflow;

class HotKeyInfo extends \Google\Model
{
  
  public $hotKeyAge;
  
  public $key;
  
  public $keyTruncated;

  
  public function setHotKeyAge($hotKeyAge)
  {
    $this->hotKeyAge = $hotKeyAge;
  }
  
  public function getHotKeyAge()
  {
    return $this->hotKeyAge;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setKeyTruncated($keyTruncated)
  {
    $this->keyTruncated = $keyTruncated;
  }
  
  public function getKeyTruncated()
  {
    return $this->keyTruncated;
  }
}


class_alias(HotKeyInfo::class, 'Google_Service_Dataflow_HotKeyInfo');
