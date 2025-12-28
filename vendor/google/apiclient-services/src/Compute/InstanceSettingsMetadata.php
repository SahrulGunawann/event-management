<?php


namespace Google\Service\Compute;

class InstanceSettingsMetadata extends \Google\Model
{
  
  public $items;
  
  public $kind;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(InstanceSettingsMetadata::class, 'Google_Service_Compute_InstanceSettingsMetadata');
