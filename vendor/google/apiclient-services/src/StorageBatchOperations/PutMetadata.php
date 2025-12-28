<?php


namespace Google\Service\StorageBatchOperations;

class PutMetadata extends \Google\Model
{
  
  public $cacheControl;
  
  public $contentDisposition;
  
  public $contentEncoding;
  
  public $contentLanguage;
  
  public $contentType;
  
  public $customMetadata;
  
  public $customTime;
  protected $objectRetentionType = ObjectRetention::class;
  protected $objectRetentionDataType = '';

  
  public function setCacheControl($cacheControl)
  {
    $this->cacheControl = $cacheControl;
  }
  
  public function getCacheControl()
  {
    return $this->cacheControl;
  }
  
  public function setContentDisposition($contentDisposition)
  {
    $this->contentDisposition = $contentDisposition;
  }
  
  public function getContentDisposition()
  {
    return $this->contentDisposition;
  }
  
  public function setContentEncoding($contentEncoding)
  {
    $this->contentEncoding = $contentEncoding;
  }
  
  public function getContentEncoding()
  {
    return $this->contentEncoding;
  }
  
  public function setContentLanguage($contentLanguage)
  {
    $this->contentLanguage = $contentLanguage;
  }
  
  public function getContentLanguage()
  {
    return $this->contentLanguage;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setCustomMetadata($customMetadata)
  {
    $this->customMetadata = $customMetadata;
  }
  
  public function getCustomMetadata()
  {
    return $this->customMetadata;
  }
  
  public function setCustomTime($customTime)
  {
    $this->customTime = $customTime;
  }
  
  public function getCustomTime()
  {
    return $this->customTime;
  }
  
  public function setObjectRetention(ObjectRetention $objectRetention)
  {
    $this->objectRetention = $objectRetention;
  }
  
  public function getObjectRetention()
  {
    return $this->objectRetention;
  }
}


class_alias(PutMetadata::class, 'Google_Service_StorageBatchOperations_PutMetadata');
