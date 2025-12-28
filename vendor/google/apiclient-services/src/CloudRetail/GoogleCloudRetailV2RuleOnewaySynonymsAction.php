<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleOnewaySynonymsAction extends \Google\Collection
{
  protected $collection_key = 'synonyms';
  
  public $onewayTerms;
  
  public $queryTerms;
  
  public $synonyms;

  
  public function setOnewayTerms($onewayTerms)
  {
    $this->onewayTerms = $onewayTerms;
  }
  
  public function getOnewayTerms()
  {
    return $this->onewayTerms;
  }
  
  public function setQueryTerms($queryTerms)
  {
    $this->queryTerms = $queryTerms;
  }
  
  public function getQueryTerms()
  {
    return $this->queryTerms;
  }
  
  public function setSynonyms($synonyms)
  {
    $this->synonyms = $synonyms;
  }
  
  public function getSynonyms()
  {
    return $this->synonyms;
  }
}


class_alias(GoogleCloudRetailV2RuleOnewaySynonymsAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleOnewaySynonymsAction');
