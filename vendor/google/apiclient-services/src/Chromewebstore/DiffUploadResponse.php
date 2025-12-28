<?php


namespace Google\Service\Chromewebstore;

class DiffUploadResponse extends \Google\Model
{
  
  public $objectVersion;
  protected $originalObjectType = CompositeMedia::class;
  protected $originalObjectDataType = '';

  
  public function setObjectVersion($objectVersion)
  {
    $this->objectVersion = $objectVersion;
  }
  
  public function getObjectVersion()
  {
    return $this->objectVersion;
  }
  
  public function setOriginalObject(CompositeMedia $originalObject)
  {
    $this->originalObject = $originalObject;
  }
  
  public function getOriginalObject()
  {
    return $this->originalObject;
  }
}


class_alias(DiffUploadResponse::class, 'Google_Service_Chromewebstore_DiffUploadResponse');
