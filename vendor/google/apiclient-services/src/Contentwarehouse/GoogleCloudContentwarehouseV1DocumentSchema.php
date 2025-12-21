<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DocumentSchema extends \Google\Collection
{
  protected $collection_key = 'propertyDefinitions';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $documentIsFolder;
  
  public $name;
  protected $propertyDefinitionsType = GoogleCloudContentwarehouseV1PropertyDefinition::class;
  protected $propertyDefinitionsDataType = 'array';
  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPropertyDefinitions($propertyDefinitions)
  {
    $this->propertyDefinitions = $propertyDefinitions;
  }
  
  public function getPropertyDefinitions()
  {
    return $this->propertyDefinitions;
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


class_alias(GoogleCloudContentwarehouseV1DocumentSchema::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DocumentSchema');
