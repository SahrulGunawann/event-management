<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1PhraseMatchRuleGroup extends \Google\Collection
{
  
  public const TYPE_PHRASE_MATCH_RULE_GROUP_TYPE_UNSPECIFIED = 'PHRASE_MATCH_RULE_GROUP_TYPE_UNSPECIFIED';
  
  public const TYPE_ALL_OF = 'ALL_OF';
  
  public const TYPE_ANY_OF = 'ANY_OF';
  protected $collection_key = 'phraseMatchRules';
  protected $phraseMatchRulesType = GoogleCloudContactcenterinsightsV1PhraseMatchRule::class;
  protected $phraseMatchRulesDataType = 'array';
  
  public $type;

  
  public function setPhraseMatchRules($phraseMatchRules)
  {
    $this->phraseMatchRules = $phraseMatchRules;
  }
  
  public function getPhraseMatchRules()
  {
    return $this->phraseMatchRules;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1PhraseMatchRuleGroup::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1PhraseMatchRuleGroup');
