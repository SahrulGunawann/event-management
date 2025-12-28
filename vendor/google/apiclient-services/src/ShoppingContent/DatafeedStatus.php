<?php


namespace Google\Service\ShoppingContent;

class DatafeedStatus extends \Google\Collection
{
  protected $collection_key = 'warnings';
  
  public $country;
  
  public $datafeedId;
  protected $errorsType = DatafeedStatusError::class;
  protected $errorsDataType = 'array';
  
  public $feedLabel;
  
  public $itemsTotal;
  
  public $itemsValid;
  
  public $kind;
  
  public $language;
  
  public $lastUploadDate;
  
  public $processingStatus;
  protected $warningsType = DatafeedStatusError::class;
  protected $warningsDataType = 'array';

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setDatafeedId($datafeedId)
  {
    $this->datafeedId = $datafeedId;
  }
  
  public function getDatafeedId()
  {
    return $this->datafeedId;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setFeedLabel($feedLabel)
  {
    $this->feedLabel = $feedLabel;
  }
  
  public function getFeedLabel()
  {
    return $this->feedLabel;
  }
  
  public function setItemsTotal($itemsTotal)
  {
    $this->itemsTotal = $itemsTotal;
  }
  
  public function getItemsTotal()
  {
    return $this->itemsTotal;
  }
  
  public function setItemsValid($itemsValid)
  {
    $this->itemsValid = $itemsValid;
  }
  
  public function getItemsValid()
  {
    return $this->itemsValid;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setLastUploadDate($lastUploadDate)
  {
    $this->lastUploadDate = $lastUploadDate;
  }
  
  public function getLastUploadDate()
  {
    return $this->lastUploadDate;
  }
  
  public function setProcessingStatus($processingStatus)
  {
    $this->processingStatus = $processingStatus;
  }
  
  public function getProcessingStatus()
  {
    return $this->processingStatus;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(DatafeedStatus::class, 'Google_Service_ShoppingContent_DatafeedStatus');
