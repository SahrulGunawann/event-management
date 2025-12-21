<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Context extends \Google\Collection
{
  protected $collection_key = 'parentContexts';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  
  public $metadata;
  
  public $name;
  
  public $parentContexts;
  
  public $schemaTitle;
  
  public $schemaVersion;
  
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentContexts($parentContexts)
  {
    $this->parentContexts = $parentContexts;
  }
  
  public function getParentContexts()
  {
    return $this->parentContexts;
  }
  
  public function setSchemaTitle($schemaTitle)
  {
    $this->schemaTitle = $schemaTitle;
  }
  
  public function getSchemaTitle()
  {
    return $this->schemaTitle;
  }
  
  public function setSchemaVersion($schemaVersion)
  {
    $this->schemaVersion = $schemaVersion;
  }
  
  public function getSchemaVersion()
  {
    return $this->schemaVersion;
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


class_alias(GoogleCloudAiplatformV1Context::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Context');
