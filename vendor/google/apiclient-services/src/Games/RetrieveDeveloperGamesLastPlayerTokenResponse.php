<?php


namespace Google\Service\Games;

class RetrieveDeveloperGamesLastPlayerTokenResponse extends \Google\Model
{
  protected $gamePlayerTokenType = GamePlayerToken::class;
  protected $gamePlayerTokenDataType = '';

  
  public function setGamePlayerToken(GamePlayerToken $gamePlayerToken)
  {
    $this->gamePlayerToken = $gamePlayerToken;
  }
  
  public function getGamePlayerToken()
  {
    return $this->gamePlayerToken;
  }
}


class_alias(RetrieveDeveloperGamesLastPlayerTokenResponse::class, 'Google_Service_Games_RetrieveDeveloperGamesLastPlayerTokenResponse');
