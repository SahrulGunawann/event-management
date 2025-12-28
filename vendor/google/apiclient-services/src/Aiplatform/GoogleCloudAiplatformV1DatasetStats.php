<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DatasetStats extends \Google\Collection
{
  protected $collection_key = 'userDatasetExamples';
  
  public $totalBillableCharacterCount;
  
  public $totalTuningCharacterCount;
  
  public $tuningDatasetExampleCount;
  
  public $tuningStepCount;
  protected $userDatasetExamplesType = GoogleCloudAiplatformV1Content::class;
  protected $userDatasetExamplesDataType = 'array';
  protected $userInputTokenDistributionType = GoogleCloudAiplatformV1DatasetDistribution::class;
  protected $userInputTokenDistributionDataType = '';
  protected $userMessagePerExampleDistributionType = GoogleCloudAiplatformV1DatasetDistribution::class;
  protected $userMessagePerExampleDistributionDataType = '';
  protected $userOutputTokenDistributionType = GoogleCloudAiplatformV1DatasetDistribution::class;
  protected $userOutputTokenDistributionDataType = '';

  
  public function setTotalBillableCharacterCount($totalBillableCharacterCount)
  {
    $this->totalBillableCharacterCount = $totalBillableCharacterCount;
  }
  
  public function getTotalBillableCharacterCount()
  {
    return $this->totalBillableCharacterCount;
  }
  
  public function setTotalTuningCharacterCount($totalTuningCharacterCount)
  {
    $this->totalTuningCharacterCount = $totalTuningCharacterCount;
  }
  
  public function getTotalTuningCharacterCount()
  {
    return $this->totalTuningCharacterCount;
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
  
  public function setUserMessagePerExampleDistribution(GoogleCloudAiplatformV1DatasetDistribution $userMessagePerExampleDistribution)
  {
    $this->userMessagePerExampleDistribution = $userMessagePerExampleDistribution;
  }
  
  public function getUserMessagePerExampleDistribution()
  {
    return $this->userMessagePerExampleDistribution;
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


class_alias(GoogleCloudAiplatformV1DatasetStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DatasetStats');
