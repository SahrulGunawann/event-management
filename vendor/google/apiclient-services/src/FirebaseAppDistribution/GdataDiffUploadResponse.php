<?php


namespace Google\Service\FirebaseAppDistribution;

class GdataDiffUploadResponse extends \Google\Model
{
  
  public $objectVersion;
  protected $originalObjectType = GdataCompositeMedia::class;
  protected $originalObjectDataType = '';

  
  public function setObjectVersion($objectVersion)
  {
    $this->objectVersion = $objectVersion;
  }
  
  public function getObjectVersion()
  {
    return $this->objectVersion;
  }
  
  public function setOriginalObject(GdataCompositeMedia $originalObject)
  {
    $this->originalObject = $originalObject;
  }
  
  public function getOriginalObject()
  {
    return $this->originalObject;
  }
}


class_alias(GdataDiffUploadResponse::class, 'Google_Service_FirebaseAppDistribution_GdataDiffUploadResponse');
