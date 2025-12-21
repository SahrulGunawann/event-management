<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DistillationDataStats extends \Google\Model
{
  protected $trainingDatasetStatsType = GoogleCloudAiplatformV1DatasetStats::class;
  protected $trainingDatasetStatsDataType = '';

  
  public function setTrainingDatasetStats(GoogleCloudAiplatformV1DatasetStats $trainingDatasetStats)
  {
    $this->trainingDatasetStats = $trainingDatasetStats;
  }
  
  public function getTrainingDatasetStats()
  {
    return $this->trainingDatasetStats;
  }
}


class_alias(GoogleCloudAiplatformV1DistillationDataStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DistillationDataStats');
