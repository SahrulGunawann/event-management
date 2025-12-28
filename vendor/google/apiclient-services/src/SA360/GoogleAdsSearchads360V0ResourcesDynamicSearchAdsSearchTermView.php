<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesDynamicSearchAdsSearchTermView extends \Google\Model
{
  
  public $landingPage;
  
  public $resourceName;

  
  public function setLandingPage($landingPage)
  {
    $this->landingPage = $landingPage;
  }
  
  public function getLandingPage()
  {
    return $this->landingPage;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesDynamicSearchAdsSearchTermView::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesDynamicSearchAdsSearchTermView');
