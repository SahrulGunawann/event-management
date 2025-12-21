<?php


namespace Google\Service\Compute;

class InterconnectGroupsCreateMembers extends \Google\Collection
{
  public const INTENT_MISMATCH_BEHAVIOR_CREATE = 'CREATE';
  public const INTENT_MISMATCH_BEHAVIOR_REJECT = 'REJECT';
  public const INTENT_MISMATCH_BEHAVIOR_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'interconnects';
  
  public $intentMismatchBehavior;
  protected $interconnectsType = InterconnectGroupsCreateMembersInterconnectInput::class;
  protected $interconnectsDataType = 'array';
  protected $templateInterconnectType = InterconnectGroupsCreateMembersInterconnectInput::class;
  protected $templateInterconnectDataType = '';

  
  public function setIntentMismatchBehavior($intentMismatchBehavior)
  {
    $this->intentMismatchBehavior = $intentMismatchBehavior;
  }
  
  public function getIntentMismatchBehavior()
  {
    return $this->intentMismatchBehavior;
  }
  
  public function setInterconnects($interconnects)
  {
    $this->interconnects = $interconnects;
  }
  
  public function getInterconnects()
  {
    return $this->interconnects;
  }
  
  public function setTemplateInterconnect(InterconnectGroupsCreateMembersInterconnectInput $templateInterconnect)
  {
    $this->templateInterconnect = $templateInterconnect;
  }
  
  public function getTemplateInterconnect()
  {
    return $this->templateInterconnect;
  }
}


class_alias(InterconnectGroupsCreateMembers::class, 'Google_Service_Compute_InterconnectGroupsCreateMembers');
