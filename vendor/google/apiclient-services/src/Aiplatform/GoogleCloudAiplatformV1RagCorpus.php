<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagCorpus extends \Google\Model
{
  protected $corpusStatusType = GoogleCloudAiplatformV1CorpusStatus::class;
  protected $corpusStatusDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $updateTime;
  protected $vectorDbConfigType = GoogleCloudAiplatformV1RagVectorDbConfig::class;
  protected $vectorDbConfigDataType = '';
  protected $vertexAiSearchConfigType = GoogleCloudAiplatformV1VertexAiSearchConfig::class;
  protected $vertexAiSearchConfigDataType = '';

  
  public function setCorpusStatus(GoogleCloudAiplatformV1CorpusStatus $corpusStatus)
  {
    $this->corpusStatus = $corpusStatus;
  }
  
  public function getCorpusStatus()
  {
    return $this->corpusStatus;
  }
  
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
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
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
  
  public function setVectorDbConfig(GoogleCloudAiplatformV1RagVectorDbConfig $vectorDbConfig)
  {
    $this->vectorDbConfig = $vectorDbConfig;
  }
  
  public function getVectorDbConfig()
  {
    return $this->vectorDbConfig;
  }
  
  public function setVertexAiSearchConfig(GoogleCloudAiplatformV1VertexAiSearchConfig $vertexAiSearchConfig)
  {
    $this->vertexAiSearchConfig = $vertexAiSearchConfig;
  }
  
  public function getVertexAiSearchConfig()
  {
    return $this->vertexAiSearchConfig;
  }
}


class_alias(GoogleCloudAiplatformV1RagCorpus::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagCorpus');
