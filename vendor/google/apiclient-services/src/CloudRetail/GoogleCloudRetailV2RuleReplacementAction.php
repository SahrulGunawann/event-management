<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleReplacementAction extends \Google\Collection
{
  protected $collection_key = 'queryTerms';
  
  public $queryTerms;
  
  public $replacementTerm;
  
  public $term;

  
  public function setQueryTerms($queryTerms)
  {
    $this->queryTerms = $queryTerms;
  }
  
  public function getQueryTerms()
  {
    return $this->queryTerms;
  }
  
  public function setReplacementTerm($replacementTerm)
  {
    $this->replacementTerm = $replacementTerm;
  }
  
  public function getReplacementTerm()
  {
    return $this->replacementTerm;
  }
  
  public function setTerm($term)
  {
    $this->term = $term;
  }
  
  public function getTerm()
  {
    return $this->term;
  }
}


class_alias(GoogleCloudRetailV2RuleReplacementAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleReplacementAction');
