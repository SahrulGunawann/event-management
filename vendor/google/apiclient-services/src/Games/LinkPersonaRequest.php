<?php


namespace Google\Service\Games;

class LinkPersonaRequest extends \Google\Model
{
  
  public const CARDINALITY_CONSTRAINT_ONE_PERSONA_TO_ONE_PLAYER = 'ONE_PERSONA_TO_ONE_PLAYER';
  
  public const CONFLICTING_LINKS_RESOLUTION_POLICY_KEEP_EXISTING_LINKS = 'KEEP_EXISTING_LINKS';
  
  public const CONFLICTING_LINKS_RESOLUTION_POLICY_CREATE_NEW_LINK = 'CREATE_NEW_LINK';
  
  public $cardinalityConstraint;
  
  public $conflictingLinksResolutionPolicy;
  
  public $expireTime;
  
  public $persona;
  
  public $sessionId;
  
  public $token;
  
  public $ttl;

  
  public function setCardinalityConstraint($cardinalityConstraint)
  {
    $this->cardinalityConstraint = $cardinalityConstraint;
  }
  
  public function getCardinalityConstraint()
  {
    return $this->cardinalityConstraint;
  }
  
  public function setConflictingLinksResolutionPolicy($conflictingLinksResolutionPolicy)
  {
    $this->conflictingLinksResolutionPolicy = $conflictingLinksResolutionPolicy;
  }
  
  public function getConflictingLinksResolutionPolicy()
  {
    return $this->conflictingLinksResolutionPolicy;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setPersona($persona)
  {
    $this->persona = $persona;
  }
  
  public function getPersona()
  {
    return $this->persona;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(LinkPersonaRequest::class, 'Google_Service_Games_LinkPersonaRequest');
