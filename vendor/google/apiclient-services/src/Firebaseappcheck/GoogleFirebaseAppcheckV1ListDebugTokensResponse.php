<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ListDebugTokensResponse extends \Google\Collection
{
  protected $collection_key = 'debugTokens';
  protected $debugTokensType = GoogleFirebaseAppcheckV1DebugToken::class;
  protected $debugTokensDataType = 'array';
  
  public $nextPageToken;

  
  public function setDebugTokens($debugTokens)
  {
    $this->debugTokens = $debugTokens;
  }
  
  public function getDebugTokens()
  {
    return $this->debugTokens;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleFirebaseAppcheckV1ListDebugTokensResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ListDebugTokensResponse');
