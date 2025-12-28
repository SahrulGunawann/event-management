<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAssistantSuggestion extends \Google\Model
{
  protected $debugContextType = AppsDynamiteSharedAssistantDebugContext::class;
  protected $debugContextDataType = '';
  protected $feedbackContextType = AppsDynamiteSharedAssistantFeedbackContext::class;
  protected $feedbackContextDataType = '';
  protected $findDocumentSuggestionType = AppsDynamiteSharedFindDocumentSuggestion::class;
  protected $findDocumentSuggestionDataType = '';
  
  public $serializedSuggestions;
  protected $sessionContextType = AppsDynamiteSharedAssistantSessionContext::class;
  protected $sessionContextDataType = '';

  
  public function setDebugContext(AppsDynamiteSharedAssistantDebugContext $debugContext)
  {
    $this->debugContext = $debugContext;
  }
  
  public function getDebugContext()
  {
    return $this->debugContext;
  }
  
  public function setFeedbackContext(AppsDynamiteSharedAssistantFeedbackContext $feedbackContext)
  {
    $this->feedbackContext = $feedbackContext;
  }
  
  public function getFeedbackContext()
  {
    return $this->feedbackContext;
  }
  
  public function setFindDocumentSuggestion(AppsDynamiteSharedFindDocumentSuggestion $findDocumentSuggestion)
  {
    $this->findDocumentSuggestion = $findDocumentSuggestion;
  }
  
  public function getFindDocumentSuggestion()
  {
    return $this->findDocumentSuggestion;
  }
  
  public function setSerializedSuggestions($serializedSuggestions)
  {
    $this->serializedSuggestions = $serializedSuggestions;
  }
  
  public function getSerializedSuggestions()
  {
    return $this->serializedSuggestions;
  }
  
  public function setSessionContext(AppsDynamiteSharedAssistantSessionContext $sessionContext)
  {
    $this->sessionContext = $sessionContext;
  }
  
  public function getSessionContext()
  {
    return $this->sessionContext;
  }
}


class_alias(AppsDynamiteSharedAssistantSuggestion::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAssistantSuggestion');
