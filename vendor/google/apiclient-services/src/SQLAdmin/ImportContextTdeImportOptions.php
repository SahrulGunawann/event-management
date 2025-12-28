<?php


namespace Google\Service\SQLAdmin;

class ImportContextTdeImportOptions extends \Google\Model
{
  
  public $certificatePath;
  
  public $name;
  
  public $privateKeyPassword;
  
  public $privateKeyPath;

  
  public function setCertificatePath($certificatePath)
  {
    $this->certificatePath = $certificatePath;
  }
  
  public function getCertificatePath()
  {
    return $this->certificatePath;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateKeyPassword($privateKeyPassword)
  {
    $this->privateKeyPassword = $privateKeyPassword;
  }
  
  public function getPrivateKeyPassword()
  {
    return $this->privateKeyPassword;
  }
  
  public function setPrivateKeyPath($privateKeyPath)
  {
    $this->privateKeyPath = $privateKeyPath;
  }
  
  public function getPrivateKeyPath()
  {
    return $this->privateKeyPath;
  }
}


class_alias(ImportContextTdeImportOptions::class, 'Google_Service_SQLAdmin_ImportContextTdeImportOptions');
