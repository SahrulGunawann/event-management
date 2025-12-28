<?php


namespace Google\Service\CloudRun;

class SecretVolumeSource extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $defaultMode;
  protected $itemsType = KeyToPath::class;
  protected $itemsDataType = 'array';
  
  public $optional;
  
  public $secretName;

  
  public function setDefaultMode($defaultMode)
  {
    $this->defaultMode = $defaultMode;
  }
  
  public function getDefaultMode()
  {
    return $this->defaultMode;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setOptional($optional)
  {
    $this->optional = $optional;
  }
  
  public function getOptional()
  {
    return $this->optional;
  }
  
  public function setSecretName($secretName)
  {
    $this->secretName = $secretName;
  }
  
  public function getSecretName()
  {
    return $this->secretName;
  }
}


class_alias(SecretVolumeSource::class, 'Google_Service_CloudRun_SecretVolumeSource');
