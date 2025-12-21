<?php


namespace Google\Service\SQLAdmin;

class ImportContextBakImportOptionsEncryptionOptions extends \Google\Model
{
  
  public $certPath;
  
  public $keepEncrypted;
  
  public $pvkPassword;
  
  public $pvkPath;

  
  public function setCertPath($certPath)
  {
    $this->certPath = $certPath;
  }
  
  public function getCertPath()
  {
    return $this->certPath;
  }
  
  public function setKeepEncrypted($keepEncrypted)
  {
    $this->keepEncrypted = $keepEncrypted;
  }
  
  public function getKeepEncrypted()
  {
    return $this->keepEncrypted;
  }
  
  public function setPvkPassword($pvkPassword)
  {
    $this->pvkPassword = $pvkPassword;
  }
  
  public function getPvkPassword()
  {
    return $this->pvkPassword;
  }
  
  public function setPvkPath($pvkPath)
  {
    $this->pvkPath = $pvkPath;
  }
  
  public function getPvkPath()
  {
    return $this->pvkPath;
  }
}


class_alias(ImportContextBakImportOptionsEncryptionOptions::class, 'Google_Service_SQLAdmin_ImportContextBakImportOptionsEncryptionOptions');
