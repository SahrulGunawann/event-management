<?php


namespace Google\Service\FirebaseRules;

class ListRulesetsResponse extends \Google\Collection
{
  protected $collection_key = 'rulesets';
  
  public $nextPageToken;
  protected $rulesetsType = Ruleset::class;
  protected $rulesetsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRulesets($rulesets)
  {
    $this->rulesets = $rulesets;
  }
  
  public function getRulesets()
  {
    return $this->rulesets;
  }
}


class_alias(ListRulesetsResponse::class, 'Google_Service_FirebaseRules_ListRulesetsResponse');
