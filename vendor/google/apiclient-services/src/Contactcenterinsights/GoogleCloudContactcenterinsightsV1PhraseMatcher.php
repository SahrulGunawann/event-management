<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1PhraseMatcher extends \Google\Collection
{
  
  public const ROLE_MATCH_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_MATCH_HUMAN_AGENT = 'HUMAN_AGENT';
  
  public const ROLE_MATCH_AUTOMATED_AGENT = 'AUTOMATED_AGENT';
  
  public const ROLE_MATCH_END_USER = 'END_USER';
  
  public const ROLE_MATCH_ANY_AGENT = 'ANY_AGENT';
  
  public const TYPE_PHRASE_MATCHER_TYPE_UNSPECIFIED = 'PHRASE_MATCHER_TYPE_UNSPECIFIED';
  
  public const TYPE_ALL_OF = 'ALL_OF';
  
  public const TYPE_ANY_OF = 'ANY_OF';
  protected $collection_key = 'phraseMatchRuleGroups';
  
  public $activationUpdateTime;
  
  public $active;
  
  public $displayName;
  
  public $name;
  protected $phraseMatchRuleGroupsType = GoogleCloudContactcenterinsightsV1PhraseMatchRuleGroup::class;
  protected $phraseMatchRuleGroupsDataType = 'array';
  
  public $revisionCreateTime;
  
  public $revisionId;
  
  public $roleMatch;
  
  public $type;
  
  public $updateTime;
  
  public $versionTag;

  
  public function setActivationUpdateTime($activationUpdateTime)
  {
    $this->activationUpdateTime = $activationUpdateTime;
  }
  
  public function getActivationUpdateTime()
  {
    return $this->activationUpdateTime;
  }
  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhraseMatchRuleGroups($phraseMatchRuleGroups)
  {
    $this->phraseMatchRuleGroups = $phraseMatchRuleGroups;
  }
  
  public function getPhraseMatchRuleGroups()
  {
    return $this->phraseMatchRuleGroups;
  }
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRoleMatch($roleMatch)
  {
    $this->roleMatch = $roleMatch;
  }
  
  public function getRoleMatch()
  {
    return $this->roleMatch;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersionTag($versionTag)
  {
    $this->versionTag = $versionTag;
  }
  
  public function getVersionTag()
  {
    return $this->versionTag;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1PhraseMatcher::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1PhraseMatcher');
