<?php


namespace Google\Service\DataManager;

class GcpWrappedKeyInfo extends \Google\Model
{
  
  public const KEY_TYPE_KEY_TYPE_UNSPECIFIED = 'KEY_TYPE_UNSPECIFIED';
  
  public const KEY_TYPE_XCHACHA20_POLY1305 = 'XCHACHA20_POLY1305';
  
  public $encryptedDek;
  
  public $kekUri;
  
  public $keyType;
  
  public $wipProvider;

  
  public function setEncryptedDek($encryptedDek)
  {
    $this->encryptedDek = $encryptedDek;
  }
  
  public function getEncryptedDek()
  {
    return $this->encryptedDek;
  }
  
  public function setKekUri($kekUri)
  {
    $this->kekUri = $kekUri;
  }
  
  public function getKekUri()
  {
    return $this->kekUri;
  }
  
  public function setKeyType($keyType)
  {
    $this->keyType = $keyType;
  }
  
  public function getKeyType()
  {
    return $this->keyType;
  }
  
  public function setWipProvider($wipProvider)
  {
    $this->wipProvider = $wipProvider;
  }
  
  public function getWipProvider()
  {
    return $this->wipProvider;
  }
}


class_alias(GcpWrappedKeyInfo::class, 'Google_Service_DataManager_GcpWrappedKeyInfo');
