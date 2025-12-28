<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CompleteQueryResponseQuerySuggestion extends \Google\Collection
{
  protected $collection_key = 'completableFieldPaths';
  
  public $completableFieldPaths;
  
  public $suggestion;

  
  public function setCompletableFieldPaths($completableFieldPaths)
  {
    $this->completableFieldPaths = $completableFieldPaths;
  }
  
  public function getCompletableFieldPaths()
  {
    return $this->completableFieldPaths;
  }
  
  public function setSuggestion($suggestion)
  {
    $this->suggestion = $suggestion;
  }
  
  public function getSuggestion()
  {
    return $this->suggestion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CompleteQueryResponseQuerySuggestion::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CompleteQueryResponseQuerySuggestion');
