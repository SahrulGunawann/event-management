<?php


namespace Google\Service\FirebaseAppDistribution;

class GdataDiffUploadRequest extends \Google\Model
{
  protected $checksumsInfoType = GdataCompositeMedia::class;
  protected $checksumsInfoDataType = '';
  protected $objectInfoType = GdataCompositeMedia::class;
  protected $objectInfoDataType = '';
  
  public $objectVersion;

  
  public function setChecksumsInfo(GdataCompositeMedia $checksumsInfo)
  {
    $this->checksumsInfo = $checksumsInfo;
  }
  
  public function getChecksumsInfo()
  {
    return $this->checksumsInfo;
  }
  
  public function setObjectInfo(GdataCompositeMedia $objectInfo)
  {
    $this->objectInfo = $objectInfo;
  }
  
  public function getObjectInfo()
  {
    return $this->objectInfo;
  }
  
  public function setObjectVersion($objectVersion)
  {
    $this->objectVersion = $objectVersion;
  }
  
  public function getObjectVersion()
  {
    return $this->objectVersion;
  }
}


class_alias(GdataDiffUploadRequest::class, 'Google_Service_FirebaseAppDistribution_GdataDiffUploadRequest');
