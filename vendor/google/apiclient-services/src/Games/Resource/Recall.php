<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\LinkPersonaRequest;
use Google\Service\Games\LinkPersonaResponse;
use Google\Service\Games\ResetPersonaRequest;
use Google\Service\Games\ResetPersonaResponse;
use Google\Service\Games\RetrieveDeveloperGamesLastPlayerTokenResponse;
use Google\Service\Games\RetrieveGamesPlayerTokensResponse;
use Google\Service\Games\RetrievePlayerTokensResponse;
use Google\Service\Games\UnlinkPersonaRequest;
use Google\Service\Games\UnlinkPersonaResponse;


class Recall extends \Google\Service\Resource
{
  
  public function gamesPlayerTokens($sessionId, $optParams = [])
  {
    $params = ['sessionId' => $sessionId];
    $params = array_merge($params, $optParams);
    return $this->call('gamesPlayerTokens', [$params], RetrieveGamesPlayerTokensResponse::class);
  }
  
  public function lastTokenFromAllDeveloperGames($sessionId, $optParams = [])
  {
    $params = ['sessionId' => $sessionId];
    $params = array_merge($params, $optParams);
    return $this->call('lastTokenFromAllDeveloperGames', [$params], RetrieveDeveloperGamesLastPlayerTokenResponse::class);
  }
  
  public function linkPersona(LinkPersonaRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('linkPersona', [$params], LinkPersonaResponse::class);
  }
  
  public function resetPersona(ResetPersonaRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resetPersona', [$params], ResetPersonaResponse::class);
  }
  
  public function retrieveTokens($sessionId, $optParams = [])
  {
    $params = ['sessionId' => $sessionId];
    $params = array_merge($params, $optParams);
    return $this->call('retrieveTokens', [$params], RetrievePlayerTokensResponse::class);
  }
  
  public function unlinkPersona(UnlinkPersonaRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('unlinkPersona', [$params], UnlinkPersonaResponse::class);
  }
}


class_alias(Recall::class, 'Google_Service_Games_Resource_Recall');
