<?php


namespace Google\Service\Chromewebstore;

class DiffUploadRequest extends \Google\Model
{
  protected $checksumsInfoType = CompositeMedia::class;
  protected $checksumsInfoDataType = '';
  protected $objectInfoType = CompositeMedia::class;
  protected $objectInfoDataType = '';
  
  public $objectVersion;

  
  public function setChecksumsInfo(CompositeMedia $checksumsInfo)
  {
    $this->checksumsInfo = $checksumsInfo;
  }
  
  public function getChecksumsInfo()
  {
    return $this->checksumsInfo;
  }
  
  public function setObjectInfo(CompositeMedia $objectInfo)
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


class_alias(DiffUploadRequest::class, 'Google_Service_Chromewebstore_DiffUploadRequest');
