<?php


namespace Google\Service\Games;

class GeneratePlayGroupingApiTokenResponse extends \Google\Model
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


class_alias(GeneratePlayGroupingApiTokenResponse::class, 'Google_Service_Games_GeneratePlayGroupingApiTokenResponse');
