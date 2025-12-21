<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngine extends \Google\Model
{
  protected $contextSpecType = GoogleCloudAiplatformV1ReasoningEngineContextSpec::class;
  protected $contextSpecDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $specType = GoogleCloudAiplatformV1ReasoningEngineSpec::class;
  protected $specDataType = '';
  
  public $updateTime;

  
  public function setContextSpec(GoogleCloudAiplatformV1ReasoningEngineContextSpec $contextSpec)
  {
    $this->contextSpec = $contextSpec;
  }
  
  public function getContextSpec()
  {
    return $this->contextSpec;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSpec(GoogleCloudAiplatformV1ReasoningEngineSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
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


class_alias(GoogleCloudAiplatformV1ReasoningEngine::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngine');
