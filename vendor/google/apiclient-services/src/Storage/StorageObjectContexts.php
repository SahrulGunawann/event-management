<?php


namespace Google\Service\Storage;

class StorageObjectContexts extends \Google\Model
{
  protected $customType = ObjectCustomContextPayload::class;
  protected $customDataType = 'map';

  
  public function setCustom($custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
  }
}


class_alias(StorageObjectContexts::class, 'Google_Service_Storage_StorageObjectContexts');
