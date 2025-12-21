<?php


namespace Google\Service\VMMigrationService;

class Encryption extends \Google\Model
{
  
  public $kmsKey;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(Encryption::class, 'Google_Service_VMMigrationService_Encryption');
