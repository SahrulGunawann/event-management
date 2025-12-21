<?php


namespace Google\Service\Games;

class GenerateRecallPlayGroupingApiTokenResponse extends \Google\Model
{
  protected $tokenType = PlayGroupingApiToken::class;
  protected $tokenDataType = '';

  
  public function setToken(PlayGroupingApiToken $token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(GenerateRecallPlayGroupingApiTokenResponse::class, 'Google_Service_Games_GenerateRecallPlayGroupingApiTokenResponse');
