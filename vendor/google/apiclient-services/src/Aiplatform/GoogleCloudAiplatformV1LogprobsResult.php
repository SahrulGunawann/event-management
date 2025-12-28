<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1LogprobsResult extends \Google\Collection
{
  protected $collection_key = 'topCandidates';
  protected $chosenCandidatesType = GoogleCloudAiplatformV1LogprobsResultCandidate::class;
  protected $chosenCandidatesDataType = 'array';
  protected $topCandidatesType = GoogleCloudAiplatformV1LogprobsResultTopCandidates::class;
  protected $topCandidatesDataType = 'array';

  
  public function setChosenCandidates($chosenCandidates)
  {
    $this->chosenCandidates = $chosenCandidates;
  }
  
  public function getChosenCandidates()
  {
    return $this->chosenCandidates;
  }
  
  public function setTopCandidates($topCandidates)
  {
    $this->topCandidates = $topCandidates;
  }
  
  public function getTopCandidates()
  {
    return $this->topCandidates;
  }
}


class_alias(GoogleCloudAiplatformV1LogprobsResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1LogprobsResult');
