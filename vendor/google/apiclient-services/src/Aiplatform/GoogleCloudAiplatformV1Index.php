<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Index extends \Google\Collection
{
  
  public const INDEX_UPDATE_METHOD_INDEX_UPDATE_METHOD_UNSPECIFIED = 'INDEX_UPDATE_METHOD_UNSPECIFIED';
  
  public const INDEX_UPDATE_METHOD_BATCH_UPDATE = 'BATCH_UPDATE';
  
  public const INDEX_UPDATE_METHOD_STREAM_UPDATE = 'STREAM_UPDATE';
  protected $collection_key = 'deployedIndexes';
  
  public $createTime;
  protected $deployedIndexesType = GoogleCloudAiplatformV1DeployedIndexRef::class;
  protected $deployedIndexesDataType = 'array';
  
  public $description;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $etag;
  protected $indexStatsType = GoogleCloudAiplatformV1IndexStats::class;
  protected $indexStatsDataType = '';
  
  public $indexUpdateMethod;
  
  public $labels;
  
  public $metadata;
  
  public $metadataSchemaUri;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeployedIndexes($deployedIndexes)
  {
    $this->deployedIndexes = $deployedIndexes;
  }
  
  public function getDeployedIndexes()
  {
    return $this->deployedIndexes;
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
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIndexStats(GoogleCloudAiplatformV1IndexStats $indexStats)
  {
    $this->indexStats = $indexStats;
  }
  
  public function getIndexStats()
  {
    return $this->indexStats;
  }
  
  public function setIndexUpdateMethod($indexUpdateMethod)
  {
    $this->indexUpdateMethod = $indexUpdateMethod;
  }
  
  public function getIndexUpdateMethod()
  {
    return $this->indexUpdateMethod;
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
  
  public function setMetadataSchemaUri($metadataSchemaUri)
  {
    $this->metadataSchemaUri = $metadataSchemaUri;
  }
  
  public function getMetadataSchemaUri()
  {
    return $this->metadataSchemaUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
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


class_alias(GoogleCloudAiplatformV1Index::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Index');
