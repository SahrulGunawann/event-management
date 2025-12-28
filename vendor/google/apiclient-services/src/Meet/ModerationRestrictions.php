<?php


namespace Google\Service\Meet;

class ModerationRestrictions extends \Google\Model
{
  
  public const CHAT_RESTRICTION_RESTRICTION_TYPE_UNSPECIFIED = 'RESTRICTION_TYPE_UNSPECIFIED';
  
  public const CHAT_RESTRICTION_HOSTS_ONLY = 'HOSTS_ONLY';
  
  public const CHAT_RESTRICTION_NO_RESTRICTION = 'NO_RESTRICTION';
  
  public const DEFAULT_JOIN_AS_VIEWER_TYPE_DEFAULT_JOIN_AS_VIEWER_TYPE_UNSPECIFIED = 'DEFAULT_JOIN_AS_VIEWER_TYPE_UNSPECIFIED';
  
  public const DEFAULT_JOIN_AS_VIEWER_TYPE_ON = 'ON';
  
  public const DEFAULT_JOIN_AS_VIEWER_TYPE_OFF = 'OFF';
  
  public const PRESENT_RESTRICTION_RESTRICTION_TYPE_UNSPECIFIED = 'RESTRICTION_TYPE_UNSPECIFIED';
  
  public const PRESENT_RESTRICTION_HOSTS_ONLY = 'HOSTS_ONLY';
  
  public const PRESENT_RESTRICTION_NO_RESTRICTION = 'NO_RESTRICTION';
  
  public const REACTION_RESTRICTION_RESTRICTION_TYPE_UNSPECIFIED = 'RESTRICTION_TYPE_UNSPECIFIED';
  
  public const REACTION_RESTRICTION_HOSTS_ONLY = 'HOSTS_ONLY';
  
  public const REACTION_RESTRICTION_NO_RESTRICTION = 'NO_RESTRICTION';
  
  public $chatRestriction;
  
  public $defaultJoinAsViewerType;
  
  public $presentRestriction;
  
  public $reactionRestriction;

  
  public function setChatRestriction($chatRestriction)
  {
    $this->chatRestriction = $chatRestriction;
  }
  
  public function getChatRestriction()
  {
    return $this->chatRestriction;
  }
  
  public function setDefaultJoinAsViewerType($defaultJoinAsViewerType)
  {
    $this->defaultJoinAsViewerType = $defaultJoinAsViewerType;
  }
  
  public function getDefaultJoinAsViewerType()
  {
    return $this->defaultJoinAsViewerType;
  }
  
  public function setPresentRestriction($presentRestriction)
  {
    $this->presentRestriction = $presentRestriction;
  }
  
  public function getPresentRestriction()
  {
    return $this->presentRestriction;
  }
  
  public function setReactionRestriction($reactionRestriction)
  {
    $this->reactionRestriction = $reactionRestriction;
  }
  
  public function getReactionRestriction()
  {
    return $this->reactionRestriction;
  }
}


class_alias(ModerationRestrictions::class, 'Google_Service_Meet_ModerationRestrictions');
