<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaCreateUserLinkRequest extends \Google\Model
{
  
  public $notifyNewUser;
  
  public $parent;
  protected $userLinkType = GoogleAnalyticsAdminV1alphaUserLink::class;
  protected $userLinkDataType = '';

  
  public function setNotifyNewUser($notifyNewUser)
  {
    $this->notifyNewUser = $notifyNewUser;
  }
  
  public function getNotifyNewUser()
  {
    return $this->notifyNewUser;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setUserLink(GoogleAnalyticsAdminV1alphaUserLink $userLink)
  {
    $this->userLink = $userLink;
  }
  
  public function getUserLink()
  {
    return $this->userLink;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaCreateUserLinkRequest::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaCreateUserLinkRequest');
