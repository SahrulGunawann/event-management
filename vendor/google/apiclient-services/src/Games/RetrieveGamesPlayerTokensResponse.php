<?php


namespace Google\Service\Games;

class RetrieveGamesPlayerTokensResponse extends \Google\Collection
{
  protected $collection_key = 'gamePlayerTokens';
  protected $gamePlayerTokensType = GamePlayerToken::class;
  protected $gamePlayerTokensDataType = 'array';

  
  public function setGamePlayerTokens($gamePlayerTokens)
  {
    $this->gamePlayerTokens = $gamePlayerTokens;
  }
  
  public function getGamePlayerTokens()
  {
    return $this->gamePlayerTokens;
  }
}


class_alias(RetrieveGamesPlayerTokensResponse::class, 'Google_Service_Games_RetrieveGamesPlayerTokensResponse');
