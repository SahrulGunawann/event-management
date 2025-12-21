<?php


namespace Google\Service\CloudSearch;

class AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupError extends \Google\Model
{
  
  public $authenticationUrl;
  
  public $type;

  
  public function setAuthenticationUrl($authenticationUrl)
  {
    $this->authenticationUrl = $authenticationUrl;
  }
  
  public function getAuthenticationUrl()
  {
    return $this->authenticationUrl;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupError::class, 'Google_Service_CloudSearch_AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupError');
