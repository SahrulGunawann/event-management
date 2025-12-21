<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleIgnoreAction extends \Google\Collection
{
  protected $collection_key = 'ignoreTerms';
  
  public $ignoreTerms;

  
  public function setIgnoreTerms($ignoreTerms)
  {
    $this->ignoreTerms = $ignoreTerms;
  }
  
  public function getIgnoreTerms()
  {
    return $this->ignoreTerms;
  }
}


class_alias(GoogleCloudRetailV2RuleIgnoreAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleIgnoreAction');
