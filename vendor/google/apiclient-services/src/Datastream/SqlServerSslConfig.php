<?php


namespace Google\Service\Datastream;

class SqlServerSslConfig extends \Google\Model
{
  protected $basicEncryptionType = BasicEncryption::class;
  protected $basicEncryptionDataType = '';
  protected $encryptionAndServerValidationType = EncryptionAndServerValidation::class;
  protected $encryptionAndServerValidationDataType = '';
  protected $encryptionNotEnforcedType = EncryptionNotEnforced::class;
  protected $encryptionNotEnforcedDataType = '';

  
  public function setBasicEncryption(BasicEncryption $basicEncryption)
  {
    $this->basicEncryption = $basicEncryption;
  }
  
  public function getBasicEncryption()
  {
    return $this->basicEncryption;
  }
  
  public function setEncryptionAndServerValidation(EncryptionAndServerValidation $encryptionAndServerValidation)
  {
    $this->encryptionAndServerValidation = $encryptionAndServerValidation;
  }
  
  public function getEncryptionAndServerValidation()
  {
    return $this->encryptionAndServerValidation;
  }
  
  public function setEncryptionNotEnforced(EncryptionNotEnforced $encryptionNotEnforced)
  {
    $this->encryptionNotEnforced = $encryptionNotEnforced;
  }
  
  public function getEncryptionNotEnforced()
  {
    return $this->encryptionNotEnforced;
  }
}


class_alias(SqlServerSslConfig::class, 'Google_Service_Datastream_SqlServerSslConfig');
