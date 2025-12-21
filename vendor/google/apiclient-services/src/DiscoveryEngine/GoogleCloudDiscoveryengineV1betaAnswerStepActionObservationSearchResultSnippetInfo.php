<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerStepActionObservationSearchResultSnippetInfo extends \Google\Model
{
  
  public $snippet;
  
  public $snippetStatus;

  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setSnippetStatus($snippetStatus)
  {
    $this->snippetStatus = $snippetStatus;
  }
  
  public function getSnippetStatus()
  {
    return $this->snippetStatus;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerStepActionObservationSearchResultSnippetInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerStepActionObservationSearchResultSnippetInfo');
