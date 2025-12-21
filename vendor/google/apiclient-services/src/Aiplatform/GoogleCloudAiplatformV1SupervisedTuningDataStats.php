<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SupervisedTuningDataStats extends \Google\Collection
{
  protected $collection_key = 'userDatasetExamples';
  
  public $droppedExampleReasons;
  
  public $totalBillableCharacterCount;
  
  public $totalBillableTokenCount;
  
  public $totalTruncatedExampleCount;
  
  public $totalTuningCharacterCount;
  
  public $truncatedExampleIndices;
  
  public $tuningDatasetExampleCount;
  
  public $tuningStepCount;
  protected $userDatasetExamplesType = GoogleCloudAiplatformV1Content::class;
  protected $userDatasetExamplesDataType = 'array';
  protected $userInputTokenDistributionType = GoogleCloudAiplatformV1SupervisedTuningDatasetDistribution::class;
  protected $userInputTokenDistributionDataType = '';
  protected $userMessagePerExampleDistributionType = GoogleCloudAiplatformV1SupervisedTuningDatasetDistribution::class;
  protected $userMessagePerExampleDistributionDataType = '';
  protected $userOutputTokenDistributionType = GoogleCloudAiplatformV1SupervisedTuningDatasetDistribution::class;
  protected $userOutputTokenDistributionDataType = '';

  
  public function setDroppedExampleReasons($droppedExampleReasons)
  {
    $this->droppedExampleReasons = $droppedExampleReasons;
  }
  
  public function getDroppedExampleReasons()
  {
    return $this->droppedExampleReasons;
  }
  
  public function setTotalBillableCharacterCount($totalBillableCharacterCount)
  {
    $this->totalBillableCharacterCount = $totalBillableCharacterCount;
  }
  
  public function getTotalBillableCharacterCount()
  {
    return $this->totalBillableCharacterCount;
  }
  
  public function setTotalBillableTokenCount($totalBillableTokenCount)
  {
    $this->totalBillableTokenCount = $totalBillableTokenCount;
  }
  
  public function getTotalBillableTokenCount()
  {
    return $this->totalBillableTokenCount;
  }
  
  public function setTotalTruncatedExampleCount($totalTruncatedExampleCount)
  {
    $this->totalTruncatedExampleCount = $totalTruncatedExampleCount;
  }
  
  public function getTotalTruncatedExampleCount()
  {
    return $this->totalTruncatedExampleCount;
  }
  
  public function setTotalTuningCharacterCount($totalTuningCharacterCount)
  {
    $this->totalTuningCharacterCount = $totalTuningCharacterCount;
  }
  
  public function getTotalTuningCharacterCount()
  {
    return $this->totalTuningCharacterCount;
  }
  
  public function setTruncatedExampleIndices($truncatedExampleIndices)
  {
    $this->truncatedExampleIndices = $truncatedExampleIndices;
  }
  
  public function getTruncatedExampleIndices()
  {
    return $this->truncatedExampleIndices;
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
  
  public function setUserInputTokenDistribution(GoogleCloudAiplatformV1SupervisedTuningDatasetDistribution $userInputTokenDistribution)
  {
    $this->userInputTokenDistribution = $userInputTokenDistribution;
  }
  
  public function getUserInputTokenDistribution()
  {
    return $this->userInputTokenDistribution;
  }
  
  public function setUserMessagePerExampleDistribution(GoogleCloudAiplatformV1SupervisedTuningDatasetDistribution $userMessagePerExampleDistribution)
  {
    $this->userMessagePerExampleDistribution = $userMessagePerExampleDistribution;
  }
  
  public function getUserMessagePerExampleDistribution()
  {
    return $this->userMessagePerExampleDistribution;
  }
  
  public function setUserOutputTokenDistribution(GoogleCloudAiplatformV1SupervisedTuningDatasetDistribution $userOutputTokenDistribution)
  {
    $this->userOutputTokenDistribution = $userOutputTokenDistribution;
  }
  
  public function getUserOutputTokenDistribution()
  {
    return $this->userOutputTokenDistribution;
  }
}


class_alias(GoogleCloudAiplatformV1SupervisedTuningDataStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SupervisedTuningDataStats');
