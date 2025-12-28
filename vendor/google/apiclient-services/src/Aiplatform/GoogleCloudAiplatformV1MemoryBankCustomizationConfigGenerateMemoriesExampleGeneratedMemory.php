<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleGeneratedMemory extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $fact;
  protected $topicsType = GoogleCloudAiplatformV1MemoryTopicId::class;
  protected $topicsDataType = 'array';

  
  public function setFact($fact)
  {
    $this->fact = $fact;
  }
  
  public function getFact()
  {
    return $this->fact;
  }
  
  public function setTopics($topics)
  {
    $this->topics = $topics;
  }
  
  public function getTopics()
  {
    return $this->topics;
  }
}


class_alias(GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleGeneratedMemory::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleGeneratedMemory');
