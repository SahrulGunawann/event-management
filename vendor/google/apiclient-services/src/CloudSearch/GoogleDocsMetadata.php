<?php


namespace Google\Service\CloudSearch;

class GoogleDocsMetadata extends \Google\Model
{
  protected $aclInfoType = AclInfo::class;
  protected $aclInfoDataType = '';
  
  public $documentType;
  
  public $fileExtension;
  
  public $lastContentModifiedTimestamp;
  
  public $numSubscribers;
  
  public $numViewers;
  protected $resultInfoType = GoogleDocsResultInfo::class;
  protected $resultInfoDataType = '';
  protected $typeInfoType = TypeInfo::class;
  protected $typeInfoDataType = '';

  
  public function setAclInfo(AclInfo $aclInfo)
  {
    $this->aclInfo = $aclInfo;
  }
  
  public function getAclInfo()
  {
    return $this->aclInfo;
  }
  
  public function setDocumentType($documentType)
  {
    $this->documentType = $documentType;
  }
  
  public function getDocumentType()
  {
    return $this->documentType;
  }
  
  public function setFileExtension($fileExtension)
  {
    $this->fileExtension = $fileExtension;
  }
  
  public function getFileExtension()
  {
    return $this->fileExtension;
  }
  
  public function setLastContentModifiedTimestamp($lastContentModifiedTimestamp)
  {
    $this->lastContentModifiedTimestamp = $lastContentModifiedTimestamp;
  }
  
  public function getLastContentModifiedTimestamp()
  {
    return $this->lastContentModifiedTimestamp;
  }
  
  public function setNumSubscribers($numSubscribers)
  {
    $this->numSubscribers = $numSubscribers;
  }
  
  public function getNumSubscribers()
  {
    return $this->numSubscribers;
  }
  
  public function setNumViewers($numViewers)
  {
    $this->numViewers = $numViewers;
  }
  
  public function getNumViewers()
  {
    return $this->numViewers;
  }
  
  public function setResultInfo(GoogleDocsResultInfo $resultInfo)
  {
    $this->resultInfo = $resultInfo;
  }
  
  public function getResultInfo()
  {
    return $this->resultInfo;
  }
  
  public function setTypeInfo(TypeInfo $typeInfo)
  {
    $this->typeInfo = $typeInfo;
  }
  
  public function getTypeInfo()
  {
    return $this->typeInfo;
  }
}


class_alias(GoogleDocsMetadata::class, 'Google_Service_CloudSearch_GoogleDocsMetadata');
