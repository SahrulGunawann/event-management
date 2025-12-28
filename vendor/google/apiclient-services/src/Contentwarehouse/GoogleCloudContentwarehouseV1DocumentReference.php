<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DocumentReference extends \Google\Model
{
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $documentIsFolder;
  
  public $documentIsLegalHoldFolder;
  
  public $documentIsRetentionFolder;
  
  public $documentName;
  
  public $snippet;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentIsFolder($documentIsFolder)
  {
    $this->documentIsFolder = $documentIsFolder;
  }
  
  public function getDocumentIsFolder()
  {
    return $this->documentIsFolder;
  }
  
  public function setDocumentIsLegalHoldFolder($documentIsLegalHoldFolder)
  {
    $this->documentIsLegalHoldFolder = $documentIsLegalHoldFolder;
  }
  
  public function getDocumentIsLegalHoldFolder()
  {
    return $this->documentIsLegalHoldFolder;
  }
  
  public function setDocumentIsRetentionFolder($documentIsRetentionFolder)
  {
    $this->documentIsRetentionFolder = $documentIsRetentionFolder;
  }
  
  public function getDocumentIsRetentionFolder()
  {
    return $this->documentIsRetentionFolder;
  }
  
  public function setDocumentName($documentName)
  {
    $this->documentName = $documentName;
  }
  
  public function getDocumentName()
  {
    return $this->documentName;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContentwarehouseV1DocumentReference::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DocumentReference');
