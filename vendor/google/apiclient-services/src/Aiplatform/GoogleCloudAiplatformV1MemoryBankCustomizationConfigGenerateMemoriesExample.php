<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExample extends \Google\Collection
{
  protected $collection_key = 'generatedMemories';
  protected $conversationSourceType = GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleConversationSource::class;
  protected $conversationSourceDataType = '';
  protected $generatedMemoriesType = GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleGeneratedMemory::class;
  protected $generatedMemoriesDataType = 'array';

  
  public function setConversationSource(GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExampleConversationSource $conversationSource)
  {
    $this->conversationSource = $conversationSource;
  }
  
  public function getConversationSource()
  {
    return $this->conversationSource;
  }
  
  public function setGeneratedMemories($generatedMemories)
  {
    $this->generatedMemories = $generatedMemories;
  }
  
  public function getGeneratedMemories()
  {
    return $this->generatedMemories;
  }
}


class_alias(GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExample::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryBankCustomizationConfigGenerateMemoriesExample');
