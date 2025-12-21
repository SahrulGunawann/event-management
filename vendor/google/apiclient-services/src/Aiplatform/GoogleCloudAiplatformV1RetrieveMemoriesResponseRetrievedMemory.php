<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveMemoriesResponseRetrievedMemory extends \Google\Model
{
  
  public $distance;
  protected $memoryType = GoogleCloudAiplatformV1Memory::class;
  protected $memoryDataType = '';

  public function setDistance($distance)
  {
    $this->distance = $distance;
  }
  public function getDistance()
  {
    return $this->distance;
  }
  
  public function setMemory(GoogleCloudAiplatformV1Memory $memory)
  {
    $this->memory = $memory;
  }
  
  public function getMemory()
  {
    return $this->memory;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveMemoriesResponseRetrievedMemory::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveMemoriesResponseRetrievedMemory');
