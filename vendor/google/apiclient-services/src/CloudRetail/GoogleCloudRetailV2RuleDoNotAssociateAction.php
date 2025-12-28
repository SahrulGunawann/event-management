<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleDoNotAssociateAction extends \Google\Collection
{
  protected $collection_key = 'terms';
  
  public $doNotAssociateTerms;
  
  public $queryTerms;
  
  public $terms;

  
  public function setDoNotAssociateTerms($doNotAssociateTerms)
  {
    $this->doNotAssociateTerms = $doNotAssociateTerms;
  }
  
  public function getDoNotAssociateTerms()
  {
    return $this->doNotAssociateTerms;
  }
  
  public function setQueryTerms($queryTerms)
  {
    $this->queryTerms = $queryTerms;
  }
  
  public function getQueryTerms()
  {
    return $this->queryTerms;
  }
  
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
}


class_alias(GoogleCloudRetailV2RuleDoNotAssociateAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleDoNotAssociateAction');
