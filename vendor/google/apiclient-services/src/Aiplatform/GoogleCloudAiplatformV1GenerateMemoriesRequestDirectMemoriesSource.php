<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateMemoriesRequestDirectMemoriesSource extends \Google\Collection
{
  protected $collection_key = 'directMemories';
  protected $directMemoriesType = GoogleCloudAiplatformV1GenerateMemoriesRequestDirectMemoriesSourceDirectMemory::class;
  protected $directMemoriesDataType = 'array';

  
  public function setDirectMemories($directMemories)
  {
    $this->directMemories = $directMemories;
  }
  
  public function getDirectMemories()
  {
    return $this->directMemories;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateMemoriesRequestDirectMemoriesSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateMemoriesRequestDirectMemoriesSource');
