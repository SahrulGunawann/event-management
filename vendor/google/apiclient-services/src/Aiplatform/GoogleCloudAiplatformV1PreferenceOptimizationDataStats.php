<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PreferenceOptimizationDataStats extends \Google\Collection
{
  protected $collection_key = 'userDatasetExamples';
  
  public $droppedExampleIndices;
  
  public $droppedExampleReasons;
  protected $scoreVariancePerExampleDistributionType = GoogleCloudAiplatformV1DatasetDistribution::class;
  protected $scoreVariancePerExampleDistributionDataType = '';
  protected $scoresDistributionType = GoogleCloudAiplatformV1DatasetDistribution::class;
  protected $scoresDistributionDataType = '';
  
  public $totalBillableTokenCount;
  
  public $tuningDatasetExampleCount;
  
  public $tuningStepCount;
  protected $userDatasetExamplesType = GoogleCloudAiplatformV1GeminiPreferenceExample::class;
  protected $userDatasetExamplesDataType = 'array';
  protected $userInputTokenDistributionType = GoogleCloudAiplatformV1DatasetDistribution::class;
  protected $userInputTokenDistributionDataType = '';
  protected $userOutputTokenDistributionType = GoogleCloudAiplatformV1DatasetDistribution::class;
  protected $userOutputTokenDistributionDataType = '';

  
  public function setDroppedExampleIndices($droppedExampleIndices)
  {
    $this->droppedExampleIndices = $droppedExampleIndices;
  }
  
  public function getDroppedExampleIndices()
  {
    return $this->droppedExampleIndices;
  }
  
  public function setDroppedExampleReasons($droppedExampleReasons)
  {
    $this->droppedExampleReasons = $droppedExampleReasons;
  }
  
  public function getDroppedExampleReasons()
  {
    return $this->droppedExampleReasons;
  }
  
  public function setScoreVariancePerExampleDistribution(GoogleCloudAiplatformV1DatasetDistribution $scoreVariancePerExampleDistribution)
  {
    $this->scoreVariancePerExampleDistribution = $scoreVariancePerExampleDistribution;
  }
  
  public function getScoreVariancePerExampleDistribution()
  {
    return $this->scoreVariancePerExampleDistribution;
  }
  
  public function setScoresDistribution(GoogleCloudAiplatformV1DatasetDistribution $scoresDistribution)
  {
    $this->scoresDistribution = $scoresDistribution;
  }
  
  public function getScoresDistribution()
  {
    return $this->scoresDistribution;
  }
  
  public function setTotalBillableTokenCount($totalBillableTokenCount)
  {
    $this->totalBillableTokenCount = $totalBillableTokenCount;
  }
  
  public function getTotalBillableTokenCount()
  {
    return $this->totalBillableTokenCount;
  }
  
  public function setTuningDatasetExampleCount($tuningDatasetExampleCount)
  {
    $this->tuningDatasetExampleCount = $tuningDatasetExampleCount;
  }
  
  public function getTuningDatasetExampleCount()
  {
    return $this->tuningDatasetExampleCount;
  }
  
  public function setTuningStepCount($tuningStepCount)
  {
    $this->tuningStepCount = $tuningStepCount;
  }
  
  public function getTuningStepCount()
  {
    return $this->tuningStepCount;
  }
  
  public function setUserDatasetExamples($userDatasetExamples)
  {
    $this->userDatasetExamples = $userDatasetExamples;
  }
  
  public function getUserDatasetExamples()
  {
    return $this->userDatasetExamples;
  }
  
  public function setUserInputTokenDistribution(GoogleCloudAiplatformV1DatasetDistribution $userInputTokenDistribution)
  {
    $this->userInputTokenDistribution = $userInputTokenDistribution;
  }
  
  public function getUserInputTokenDistribution()
  {
    return $this->userInputTokenDistribution;
  }
  
  public function setUserOutputTokenDistribution(GoogleCloudAiplatformV1DatasetDistribution $userOutputTokenDistribution)
  {
    $this->userOutputTokenDistribution = $userOutputTokenDistribution;
  }
  
  public function getUserOutputTokenDistribution()
  {
    return $this->userOutputTokenDistribution;
  }
}


class_alias(GoogleCloudAiplatformV1PreferenceOptimizationDataStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PreferenceOptimizationDataStats');
