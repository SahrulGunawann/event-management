<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryRevision extends \Google\Collection
{
  protected $collection_key = 'extractedMemories';
  
  public $createTime;
  
  public $expireTime;
  protected $extractedMemoriesType = GoogleCloudAiplatformV1IntermediateExtractedMemory::class;
  protected $extractedMemoriesDataType = 'array';
  
  public $fact;
  
  public $labels;
  
  public $name;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setExtractedMemories($extractedMemories)
  {
    $this->extractedMemories = $extractedMemories;
  }
  
  public function getExtractedMemories()
  {
    return $this->extractedMemories;
  }
  
  public function setFact($fact)
  {
    $this->fact = $fact;
  }
  
  public function getFact()
  {
    return $this->fact;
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
}


class_alias(GoogleCloudAiplatformV1MemoryRevision::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryRevision');
