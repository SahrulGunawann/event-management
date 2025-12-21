<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAssistantAnnotationData extends \Google\Model
{
  protected $suggestionType = AppsDynamiteSharedAssistantSuggestion::class;
  protected $suggestionDataType = '';
  protected $unfulfillableType = AppsDynamiteSharedAssistantUnfulfillableRequest::class;
  protected $unfulfillableDataType = '';

  
  public function setSuggestion(AppsDynamiteSharedAssistantSuggestion $suggestion)
  {
    $this->suggestion = $suggestion;
  }
  
  public function getSuggestion()
  {
    return $this->suggestion;
  }
  
  public function setUnfulfillable(AppsDynamiteSharedAssistantUnfulfillableRequest $unfulfillable)
  {
    $this->unfulfillable = $unfulfillable;
  }
  
  public function getUnfulfillable()
  {
    return $this->unfulfillable;
  }
}


class_alias(AppsDynamiteSharedAssistantAnnotationData::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAssistantAnnotationData');
