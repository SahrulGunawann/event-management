<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaUpdateUserLinkRequest extends \Google\Model
{
  protected $userLinkType = GoogleAnalyticsAdminV1alphaUserLink::class;
  protected $userLinkDataType = '';

  
  public function setUserLink(GoogleAnalyticsAdminV1alphaUserLink $userLink)
  {
    $this->userLink = $userLink;
  }
  
  public function getUserLink()
  {
    return $this->userLink;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaUpdateUserLinkRequest::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaUpdateUserLinkRequest');
