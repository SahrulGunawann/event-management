<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpecSnippetSpec extends \Google\Model
{
  
  public $maxSnippetCount;
  
  public $referenceOnly;
  
  public $returnSnippet;

  
  public function setMaxSnippetCount($maxSnippetCount)
  {
    $this->maxSnippetCount = $maxSnippetCount;
  }
  
  public function getMaxSnippetCount()
  {
    return $this->maxSnippetCount;
  }
  
  public function setReferenceOnly($referenceOnly)
  {
    $this->referenceOnly = $referenceOnly;
  }
  
  public function getReferenceOnly()
  {
    return $this->referenceOnly;
  }
  
  public function setReturnSnippet($returnSnippet)
  {
    $this->returnSnippet = $returnSnippet;
  }
  
  public function getReturnSnippet()
  {
    return $this->returnSnippet;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpecSnippetSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpecSnippetSpec');
