<?php


namespace Google\Service\Games;

class RetrievePlayerTokensResponse extends \Google\Collection
{
  protected $collection_key = 'tokens';
  protected $tokensType = RecallToken::class;
  protected $tokensDataType = 'array';

  
  public function setTokens($tokens)
  {
    $this->tokens = $tokens;
  }
  
  public function getTokens()
  {
    return $this->tokens;
  }
}


class_alias(RetrievePlayerTokensResponse::class, 'Google_Service_Games_RetrievePlayerTokensResponse');
