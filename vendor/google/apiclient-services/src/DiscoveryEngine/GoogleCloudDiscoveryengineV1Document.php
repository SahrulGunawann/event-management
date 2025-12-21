<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Document extends \Google\Model
{
  protected $aclInfoType = GoogleCloudDiscoveryengineV1DocumentAclInfo::class;
  protected $aclInfoDataType = '';
  protected $contentType = GoogleCloudDiscoveryengineV1DocumentContent::class;
  protected $contentDataType = '';
  
  public $derivedStructData;
  
  public $id;
  protected $indexStatusType = GoogleCloudDiscoveryengineV1DocumentIndexStatus::class;
  protected $indexStatusDataType = '';
  
  public $indexTime;
  
  public $jsonData;
  
  public $name;
  
  public $parentDocumentId;
  
  public $schemaId;
  
  public $structData;

  
  public function setAclInfo(GoogleCloudDiscoveryengineV1DocumentAclInfo $aclInfo)
  {
    $this->aclInfo = $aclInfo;
  }
  
  public function getAclInfo()
  {
    return $this->aclInfo;
  }
  
  public function setContent(GoogleCloudDiscoveryengineV1DocumentContent $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDerivedStructData($derivedStructData)
  {
    $this->derivedStructData = $derivedStructData;
  }
  
  public function getDerivedStructData()
  {
    return $this->derivedStructData;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIndexStatus(GoogleCloudDiscoveryengineV1DocumentIndexStatus $indexStatus)
  {
    $this->indexStatus = $indexStatus;
  }
  
  public function getIndexStatus()
  {
    return $this->indexStatus;
  }
  
  public function setIndexTime($indexTime)
  {
    $this->indexTime = $indexTime;
  }
  
  public function getIndexTime()
  {
    return $this->indexTime;
  }
  
  public function setJsonData($jsonData)
  {
    $this->jsonData = $jsonData;
  }
  
  public function getJsonData()
  {
    return $this->jsonData;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentDocumentId($parentDocumentId)
  {
    $this->parentDocumentId = $parentDocumentId;
  }
  
  public function getParentDocumentId()
  {
    return $this->parentDocumentId;
  }
  
  public function setSchemaId($schemaId)
  {
    $this->schemaId = $schemaId;
  }
  
  public function getSchemaId()
  {
    return $this->schemaId;
  }
  
  public function setStructData($structData)
  {
    $this->structData = $structData;
  }
  
  public function getStructData()
  {
    return $this->structData;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Document::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Document');
