<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2SecretVolumeSource extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $defaultMode;
  protected $itemsType = GoogleCloudRunOpV2VersionToPath::class;
  protected $itemsDataType = 'array';
  
  public $secret;

  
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
  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(GoogleCloudRunOpV2SecretVolumeSource::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2SecretVolumeSource');
