<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCardClickSuggestion extends \Google\Model
{
  
  public $actionId;
  protected $suggestionMessageIdType = MessageId::class;
  protected $suggestionMessageIdDataType = '';

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setSuggestionMessageId(MessageId $suggestionMessageId)
  {
    $this->suggestionMessageId = $suggestionMessageId;
  }
  
  public function getSuggestionMessageId()
  {
    return $this->suggestionMessageId;
  }
}


class_alias(AppsDynamiteSharedCardClickSuggestion::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCardClickSuggestion');
