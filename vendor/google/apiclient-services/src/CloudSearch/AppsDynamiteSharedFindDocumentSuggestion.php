<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedFindDocumentSuggestion extends \Google\Collection
{
  protected $collection_key = 'documentSuggestions';
  protected $documentSuggestionsType = AppsDynamiteSharedDocument::class;
  protected $documentSuggestionsDataType = 'array';
  
  public $showActionButtons;

  
  public function setDocumentSuggestions($documentSuggestions)
  {
    $this->documentSuggestions = $documentSuggestions;
  }
  
  public function getDocumentSuggestions()
  {
    return $this->documentSuggestions;
  }
  
  public function setShowActionButtons($showActionButtons)
  {
    $this->showActionButtons = $showActionButtons;
  }
  
  public function getShowActionButtons()
  {
    return $this->showActionButtons;
  }
}


class_alias(AppsDynamiteSharedFindDocumentSuggestion::class, 'Google_Service_CloudSearch_AppsDynamiteSharedFindDocumentSuggestion');
