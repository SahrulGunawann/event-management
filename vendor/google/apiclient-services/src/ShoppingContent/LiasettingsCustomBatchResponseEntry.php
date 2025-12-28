<?php


namespace Google\Service\ShoppingContent;

class LiasettingsCustomBatchResponseEntry extends \Google\Collection
{
  protected $collection_key = 'posDataProviders';
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  protected $gmbAccountsType = GmbAccounts::class;
  protected $gmbAccountsDataType = '';
  
  public $kind;
  protected $liaSettingsType = LiaSettings::class;
  protected $liaSettingsDataType = '';
  protected $omnichannelExperienceType = LiaOmnichannelExperience::class;
  protected $omnichannelExperienceDataType = '';
  protected $posDataProvidersType = PosDataProviders::class;
  protected $posDataProvidersDataType = 'array';

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setGmbAccounts(GmbAccounts $gmbAccounts)
  {
    $this->gmbAccounts = $gmbAccounts;
  }
  
  public function getGmbAccounts()
  {
    return $this->gmbAccounts;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLiaSettings(LiaSettings $liaSettings)
  {
    $this->liaSettings = $liaSettings;
  }
  
  public function getLiaSettings()
  {
    return $this->liaSettings;
  }
  
  public function setOmnichannelExperience(LiaOmnichannelExperience $omnichannelExperience)
  {
    $this->omnichannelExperience = $omnichannelExperience;
  }
  
  public function getOmnichannelExperience()
  {
    return $this->omnichannelExperience;
  }
  
  public function setPosDataProviders($posDataProviders)
  {
    $this->posDataProviders = $posDataProviders;
  }
  
  public function getPosDataProviders()
  {
    return $this->posDataProviders;
  }
}


class_alias(LiasettingsCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_LiasettingsCustomBatchResponseEntry');
