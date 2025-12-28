<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Execution extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NEW = 'NEW';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_COMPLETE = 'COMPLETE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CACHED = 'CACHED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  
  public $metadata;
  
  public $name;
  
  public $schemaTitle;
  
  public $schemaVersion;
  
  public $state;
  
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudAiplatformV1Execution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Execution');
