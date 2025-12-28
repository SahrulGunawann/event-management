<?php


namespace Google\Service\Games;

class PlayGroupingApiToken extends \Google\Model
{
  
  public $tokenValue;

  
  public function setTokenValue($tokenValue)
  {
    $this->tokenValue = $tokenValue;
  }
  
  public function getTokenValue()
  {
    return $this->tokenValue;
  }
}


class_alias(PlayGroupingApiToken::class, 'Google_Service_Games_PlayGroupingApiToken');
