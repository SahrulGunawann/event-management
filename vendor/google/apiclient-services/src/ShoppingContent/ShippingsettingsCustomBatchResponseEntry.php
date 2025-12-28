<?php


namespace Google\Service\ShoppingContent;

class ShippingsettingsCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;
  protected $shippingSettingsType = ShippingSettings::class;
  protected $shippingSettingsDataType = '';

  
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setShippingSettings(ShippingSettings $shippingSettings)
  {
    $this->shippingSettings = $shippingSettings;
  }
  
  public function getShippingSettings()
  {
    return $this->shippingSettings;
  }
}


class_alias(ShippingsettingsCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_ShippingsettingsCustomBatchResponseEntry');
