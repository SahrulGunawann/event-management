<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TuningDataStats extends \Google\Model
{
  protected $preferenceOptimizationDataStatsType = GoogleCloudAiplatformV1PreferenceOptimizationDataStats::class;
  protected $preferenceOptimizationDataStatsDataType = '';
  protected $supervisedTuningDataStatsType = GoogleCloudAiplatformV1SupervisedTuningDataStats::class;
  protected $supervisedTuningDataStatsDataType = '';

  
  public function setPreferenceOptimizationDataStats(GoogleCloudAiplatformV1PreferenceOptimizationDataStats $preferenceOptimizationDataStats)
  {
    $this->preferenceOptimizationDataStats = $preferenceOptimizationDataStats;
  }
  
  public function getPreferenceOptimizationDataStats()
  {
    return $this->preferenceOptimizationDataStats;
  }
  
  public function setSupervisedTuningDataStats(GoogleCloudAiplatformV1SupervisedTuningDataStats $supervisedTuningDataStats)
  {
    $this->supervisedTuningDataStats = $supervisedTuningDataStats;
  }
  
  public function getSupervisedTuningDataStats()
  {
    return $this->supervisedTuningDataStats;
  }
}


class_alias(GoogleCloudAiplatformV1TuningDataStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TuningDataStats');
