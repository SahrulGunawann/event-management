<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDocument extends \Google\Model
{
  protected $contentType = GoogleCloudDiscoveryengineV1betaDocumentContent::class;
  protected $contentDataType = '';
  
  public $derivedStructData;
  
  public $id;
  
  public $indexTime;
  
  public $jsonData;
  
  public $name;
  
  public $parentDocumentId;
  
  public $schemaId;
  
  public $structData;

  
  public function setContent(GoogleCloudDiscoveryengineV1betaDocumentContent $content)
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


class_alias(GoogleCloudDiscoveryengineV1betaDocument::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDocument');
