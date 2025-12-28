<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReinforcementLearningDataStats extends \Google\Model
{
  protected $preferenceDatasetStatsType = GoogleCloudAiplatformV1DatasetStats::class;
  protected $preferenceDatasetStatsDataType = '';
  protected $promptDatasetStatsType = GoogleCloudAiplatformV1DatasetStats::class;
  protected $promptDatasetStatsDataType = '';

  
  public function setPreferenceDatasetStats(GoogleCloudAiplatformV1DatasetStats $preferenceDatasetStats)
  {
    $this->preferenceDatasetStats = $preferenceDatasetStats;
  }
  
  public function getPreferenceDatasetStats()
  {
    return $this->preferenceDatasetStats;
  }
  
  public function setPromptDatasetStats(GoogleCloudAiplatformV1DatasetStats $promptDatasetStats)
  {
    $this->promptDatasetStats = $promptDatasetStats;
  }
  
  public function getPromptDatasetStats()
  {
    return $this->promptDatasetStats;
  }
}


class_alias(GoogleCloudAiplatformV1ReinforcementLearningDataStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReinforcementLearningDataStats');
