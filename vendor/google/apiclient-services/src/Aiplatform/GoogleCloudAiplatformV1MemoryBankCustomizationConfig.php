<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryBankCustomizationConfig extends \Google\Collection
{
  protected $collection_key = 'scopeKeys';
  
  public $enableThirdPersonMemories;
  protected $generateMemoriesExamplesType = GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExample::class;
  protected $generateMemoriesExamplesDataType = 'array';
  protected $memoryTopicsType = GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopic::class;
  protected $memoryTopicsDataType = 'array';
  
  public $scopeKeys;

  
  public function setEnableThirdPersonMemories($enableThirdPersonMemories)
  {
    $this->enableThirdPersonMemories = $enableThirdPersonMemories;
  }
  
  public function getEnableThirdPersonMemories()
  {
    return $this->enableThirdPersonMemories;
  }
  
  public function setGenerateMemoriesExamples($generateMemoriesExamples)
  {
    $this->generateMemoriesExamples = $generateMemoriesExamples;
  }
  
  public function getGenerateMemoriesExamples()
  {
    return $this->generateMemoriesExamples;
  }
  
  public function setMemoryTopics($memoryTopics)
  {
    $this->memoryTopics = $memoryTopics;
  }
  
  public function getMemoryTopics()
  {
    return $this->memoryTopics;
  }
  
  public function setScopeKeys($scopeKeys)
  {
    $this->scopeKeys = $scopeKeys;
  }
  
  public function getScopeKeys()
  {
    return $this->scopeKeys;
  }
}


class_alias(GoogleCloudAiplatformV1MemoryBankCustomizationConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryBankCustomizationConfig');
