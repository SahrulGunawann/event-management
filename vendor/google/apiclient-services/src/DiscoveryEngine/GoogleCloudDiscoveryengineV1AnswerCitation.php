<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerCitation extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $endIndex;
  protected $sourcesType = GoogleCloudDiscoveryengineV1AnswerCitationSource::class;
  protected $sourcesDataType = 'array';
  
  public $startIndex;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerCitation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerCitation');
