<?php


namespace Google\Service\Docs;

class SuggestedDocumentStyle extends \Google\Model
{
  protected $documentStyleType = DocumentStyle::class;
  protected $documentStyleDataType = '';
  protected $documentStyleSuggestionStateType = DocumentStyleSuggestionState::class;
  protected $documentStyleSuggestionStateDataType = '';

  
  public function setDocumentStyle(DocumentStyle $documentStyle)
  {
    $this->documentStyle = $documentStyle;
  }
  
  public function getDocumentStyle()
  {
    return $this->documentStyle;
  }
  
  public function setDocumentStyleSuggestionState(DocumentStyleSuggestionState $documentStyleSuggestionState)
  {
    $this->documentStyleSuggestionState = $documentStyleSuggestionState;
  }
  
  public function getDocumentStyleSuggestionState()
  {
    return $this->documentStyleSuggestionState;
  }
}


class_alias(SuggestedDocumentStyle::class, 'Google_Service_Docs_SuggestedDocumentStyle');
