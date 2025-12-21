<?php


namespace Google\Service\SearchConsole;

class InspectUrlIndexRequest extends \Google\Model
{
  
  public $inspectionUrl;
  
  public $languageCode;
  
  public $siteUrl;

  
  public function setInspectionUrl($inspectionUrl)
  {
    $this->inspectionUrl = $inspectionUrl;
  }
  
  public function getInspectionUrl()
  {
    return $this->inspectionUrl;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setSiteUrl($siteUrl)
  {
    $this->siteUrl = $siteUrl;
  }
  
  public function getSiteUrl()
  {
    return $this->siteUrl;
  }
}


class_alias(InspectUrlIndexRequest::class, 'Google_Service_SearchConsole_InspectUrlIndexRequest');
