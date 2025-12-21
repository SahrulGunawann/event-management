<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IndexStats extends \Google\Model
{
  
  public $shardsCount;
  
  public $sparseVectorsCount;
  
  public $vectorsCount;

  
  public function setShardsCount($shardsCount)
  {
    $this->shardsCount = $shardsCount;
  }
  
  public function getShardsCount()
  {
    return $this->shardsCount;
  }
  
  public function setSparseVectorsCount($sparseVectorsCount)
  {
    $this->sparseVectorsCount = $sparseVectorsCount;
  }
  
  public function getSparseVectorsCount()
  {
    return $this->sparseVectorsCount;
  }
  
  public function setVectorsCount($vectorsCount)
  {
    $this->vectorsCount = $vectorsCount;
  }
  
  public function getVectorsCount()
  {
    return $this->vectorsCount;
  }
}


class_alias(GoogleCloudAiplatformV1IndexStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IndexStats');
