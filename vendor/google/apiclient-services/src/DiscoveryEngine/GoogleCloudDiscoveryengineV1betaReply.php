<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaReply extends \Google\Collection
{
  protected $collection_key = 'references';
  protected $referencesType = GoogleCloudDiscoveryengineV1betaReplyReference::class;
  protected $referencesDataType = 'array';
  
  public $reply;
  protected $summaryType = GoogleCloudDiscoveryengineV1betaSearchResponseSummary::class;
  protected $summaryDataType = '';

  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setReply($reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
  
  public function setSummary(GoogleCloudDiscoveryengineV1betaSearchResponseSummary $summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaReply::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaReply');
