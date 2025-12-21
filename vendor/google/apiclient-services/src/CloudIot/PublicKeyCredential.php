<?php


namespace Google\Service\CloudIot;

class PublicKeyCredential extends \Google\Model
{
  
  public $format;
  
  public $key;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(PublicKeyCredential::class, 'Google_Service_CloudIot_PublicKeyCredential');
