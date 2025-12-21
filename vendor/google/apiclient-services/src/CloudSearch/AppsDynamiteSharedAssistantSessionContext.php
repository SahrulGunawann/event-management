<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAssistantSessionContext extends \Google\Model
{
  
  public $contextualSessionId;

  
  public function setContextualSessionId($contextualSessionId)
  {
    $this->contextualSessionId = $contextualSessionId;
  }
  
  public function getContextualSessionId()
  {
    return $this->contextualSessionId;
  }
}


class_alias(AppsDynamiteSharedAssistantSessionContext::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAssistantSessionContext');
