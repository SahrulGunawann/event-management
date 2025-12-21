<?php


namespace Google\Service\SQLAdmin;

class ImportContextBakImportOptions extends \Google\Model
{
  
  public const BAK_TYPE_BAK_TYPE_UNSPECIFIED = 'BAK_TYPE_UNSPECIFIED';
  
  public const BAK_TYPE_FULL = 'FULL';
  
  public const BAK_TYPE_DIFF = 'DIFF';
  
  public const BAK_TYPE_TLOG = 'TLOG';
  
  public $bakType;
  protected $encryptionOptionsType = ImportContextBakImportOptionsEncryptionOptions::class;
  protected $encryptionOptionsDataType = '';
  
  public $noRecovery;
  
  public $recoveryOnly;
  
  public $stopAt;
  
  public $stopAtMark;
  
  public $striped;

  
  public function setBakType($bakType)
  {
    $this->bakType = $bakType;
  }
  
  public function getBakType()
  {
    return $this->bakType;
  }
  
  public function setEncryptionOptions(ImportContextBakImportOptionsEncryptionOptions $encryptionOptions)
  {
    $this->encryptionOptions = $encryptionOptions;
  }
  
  public function getEncryptionOptions()
  {
    return $this->encryptionOptions;
  }
  
  public function setNoRecovery($noRecovery)
  {
    $this->noRecovery = $noRecovery;
  }
  
  public function getNoRecovery()
  {
    return $this->noRecovery;
  }
  
  public function setRecoveryOnly($recoveryOnly)
  {
    $this->recoveryOnly = $recoveryOnly;
  }
  
  public function getRecoveryOnly()
  {
    return $this->recoveryOnly;
  }
  
  public function setStopAt($stopAt)
  {
    $this->stopAt = $stopAt;
  }
  
  public function getStopAt()
  {
    return $this->stopAt;
  }
  
  public function setStopAtMark($stopAtMark)
  {
    $this->stopAtMark = $stopAtMark;
  }
  
  public function getStopAtMark()
  {
    return $this->stopAtMark;
  }
  
  public function setStriped($striped)
  {
    $this->striped = $striped;
  }
  
  public function getStriped()
  {
    return $this->striped;
  }
}


class_alias(ImportContextBakImportOptions::class, 'Google_Service_SQLAdmin_ImportContextBakImportOptions');
