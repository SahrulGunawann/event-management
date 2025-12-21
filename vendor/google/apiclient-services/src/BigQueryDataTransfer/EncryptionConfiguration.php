<?php


namespace Google\Service\BigQueryDataTransfer;

class EncryptionConfiguration extends \Google\Model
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


class_alias(EncryptionConfiguration::class, 'Google_Service_BigQueryDataTransfer_EncryptionConfiguration');
