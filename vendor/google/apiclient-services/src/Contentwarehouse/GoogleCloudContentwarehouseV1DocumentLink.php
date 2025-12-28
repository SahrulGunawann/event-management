<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DocumentLink extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SOFT_DELETED = 'SOFT_DELETED';
  
  public $createTime;
  
  public $description;
  
  public $name;
  protected $sourceDocumentReferenceType = GoogleCloudContentwarehouseV1DocumentReference::class;
  protected $sourceDocumentReferenceDataType = '';
  
  public $state;
  protected $targetDocumentReferenceType = GoogleCloudContentwarehouseV1DocumentReference::class;
  protected $targetDocumentReferenceDataType = '';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceDocumentReference(GoogleCloudContentwarehouseV1DocumentReference $sourceDocumentReference)
  {
    $this->sourceDocumentReference = $sourceDocumentReference;
  }
  
  public function getSourceDocumentReference()
  {
    return $this->sourceDocumentReference;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetDocumentReference(GoogleCloudContentwarehouseV1DocumentReference $targetDocumentReference)
  {
    $this->targetDocumentReference = $targetDocumentReference;
  }
  
  public function getTargetDocumentReference()
  {
    return $this->targetDocumentReference;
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


class_alias(GoogleCloudContentwarehouseV1DocumentLink::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DocumentLink');
