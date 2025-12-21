<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedOriginAppSuggestion extends \Google\Model
{
  protected $appIdType = AppId::class;
  protected $appIdDataType = '';
  protected $cardClickSuggestionType = AppsDynamiteSharedCardClickSuggestion::class;
  protected $cardClickSuggestionDataType = '';

  
  public function setAppId(AppId $appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setCardClickSuggestion(AppsDynamiteSharedCardClickSuggestion $cardClickSuggestion)
  {
    $this->cardClickSuggestion = $cardClickSuggestion;
  }
  
  public function getCardClickSuggestion()
  {
    return $this->cardClickSuggestion;
  }
}


class_alias(AppsDynamiteSharedOriginAppSuggestion::class, 'Google_Service_CloudSearch_AppsDynamiteSharedOriginAppSuggestion');
