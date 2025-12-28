<?php


namespace Google\Service\FirebaseDynamicLinks;

class DesktopInfo extends \Google\Model
{
  
  public $desktopFallbackLink;

  
  public function setDesktopFallbackLink($desktopFallbackLink)
  {
    $this->desktopFallbackLink = $desktopFallbackLink;
  }
  
  public function getDesktopFallbackLink()
  {
    return $this->desktopFallbackLink;
  }
}


class_alias(DesktopInfo::class, 'Google_Service_FirebaseDynamicLinks_DesktopInfo');
