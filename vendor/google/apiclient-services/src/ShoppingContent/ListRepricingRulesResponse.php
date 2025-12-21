<?php


namespace Google\Service\ShoppingContent;

class ListRepricingRulesResponse extends \Google\Collection
{
  protected $collection_key = 'repricingRules';
  
  public $nextPageToken;
  
  public $repricingRules;
  protected $repricingRulesType = RepricingRule::class;
  protected $repricingRulesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRepricingRules($repricingRules)
  {
    $this->repricingRules = $repricingRules;
  }
  
  public function getRepricingRules()
  {
    return $this->repricingRules;
  }
}


class_alias(ListRepricingRulesResponse::class, 'Google_Service_ShoppingContent_ListRepricingRulesResponse');
