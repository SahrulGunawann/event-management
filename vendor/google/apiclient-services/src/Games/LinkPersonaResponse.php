<?php


namespace Google\Service\Games;

class LinkPersonaResponse extends \Google\Model
{
  
  public const STATE_LINK_CREATED = 'LINK_CREATED';
  
  public const STATE_PERSONA_OR_PLAYER_ALREADY_LINKED = 'PERSONA_OR_PLAYER_ALREADY_LINKED';
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(LinkPersonaResponse::class, 'Google_Service_Games_LinkPersonaResponse');
