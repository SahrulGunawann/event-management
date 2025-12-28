<?php


namespace Google\Service\Looker;

class ExportEncryptionConfig extends \Google\Model
{
  
  public $kmsKeyName;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(ExportEncryptionConfig::class, 'Google_Service_Looker_ExportEncryptionConfig');
