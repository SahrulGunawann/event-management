<?php


namespace Google\Service\FirebaseDynamicLinks;

class NavigationInfo extends \Google\Model
{
  
  public $enableForcedRedirect;

  
  public function setEnableForcedRedirect($enableForcedRedirect)
  {
    $this->enableForcedRedirect = $enableForcedRedirect;
  }
  
  public function getEnableForcedRedirect()
  {
    return $this->enableForcedRedirect;
  }
}


class_alias(NavigationInfo::class, 'Google_Service_FirebaseDynamicLinks_NavigationInfo');
