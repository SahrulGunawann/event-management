<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'contentValidationStats';
  protected $contentValidationStatsType = GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataContentValidationStats::class;
  protected $contentValidationStatsDataType = 'array';
  
  public $dataBytesCount;

  
  public function setContentValidationStats($contentValidationStats)
  {
    $this->contentValidationStats = $contentValidationStats;
  }
  
  public function getContentValidationStats()
  {
    return $this->contentValidationStats;
  }
  
  public function setDataBytesCount($dataBytesCount)
  {
    $this->dataBytesCount = $dataBytesCount;
  }
  
  public function getDataBytesCount()
  {
    return $this->dataBytesCount;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadata');
