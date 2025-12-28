<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentResponse extends \Google\Collection
{
  protected $collection_key = 'candidates';
  protected $candidatesType = GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidate::class;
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


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentResponse');
