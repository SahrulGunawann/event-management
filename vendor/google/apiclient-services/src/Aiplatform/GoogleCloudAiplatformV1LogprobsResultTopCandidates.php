<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1LogprobsResultTopCandidates extends \Google\Collection
{
  protected $collection_key = 'candidates';
  protected $candidatesType = GoogleCloudAiplatformV1LogprobsResultCandidate::class;
  protected $candidatesDataType = 'array';

  
  public function setCandidates($candidates)
  {
    $this->candidates = $candidates;
  }
  
  public function getCandidates()
  {
    return $this->candidates;
  }
}


class_alias(GoogleCloudAiplatformV1LogprobsResultTopCandidates::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1LogprobsResultTopCandidates');
