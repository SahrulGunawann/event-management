<?php


namespace Google\Service\ShoppingContent;

class Css extends \Google\Collection
{
  protected $collection_key = 'labelIds';
  
  public $cssDomainId;
  
  public $cssGroupId;
  
  public $displayName;
  
  public $fullName;
  
  public $homepageUri;
  
  public $labelIds;

  
  public function setCssDomainId($cssDomainId)
  {
    $this->cssDomainId = $cssDomainId;
  }
  
  public function getCssDomainId()
  {
    return $this->cssDomainId;
  }
  
  public function setCssGroupId($cssGroupId)
  {
    $this->cssGroupId = $cssGroupId;
  }
  
  public function getCssGroupId()
  {
    return $this->cssGroupId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFullName($fullName)
  {
    $this->fullName = $fullName;
  }
  
  public function getFullName()
  {
    return $this->fullName;
  }
  
  public function setHomepageUri($homepageUri)
  {
    $this->homepageUri = $homepageUri;
  }
  
  public function getHomepageUri()
  {
    return $this->homepageUri;
  }
  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
}


class_alias(Css::class, 'Google_Service_ShoppingContent_Css');
