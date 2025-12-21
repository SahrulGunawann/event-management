<?php


namespace Google\Service\CloudLifeSciences;

class Secret extends \Google\Model
{
  
  public $cipherText;
  
  public $keyName;

  
  public function setCipherText($cipherText)
  {
    $this->cipherText = $cipherText;
  }
  
  public function getCipherText()
  {
    return $this->cipherText;
  }
  
  public function setKeyName($keyName)
  {
    $this->keyName = $keyName;
  }
  
  public function getKeyName()
  {
    return $this->keyName;
  }
}


class_alias(Secret::class, 'Google_Service_CloudLifeSciences_Secret');
