<?php


namespace Google\Service\Analytics;

class WebPropertySummary extends \Google\Collection
{
  protected $collection_key = 'profiles';
  
  public $id;
  
  public $internalWebPropertyId;
  
  public $kind;
  
  public $level;
  
  public $name;
  protected $profilesType = ProfileSummary::class;
  protected $profilesDataType = 'array';
  
  public $starred;
  
  public $websiteUrl;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInternalWebPropertyId($internalWebPropertyId)
  {
    $this->internalWebPropertyId = $internalWebPropertyId;
  }
  
  public function getInternalWebPropertyId()
  {
    return $this->internalWebPropertyId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProfiles($profiles)
  {
    $this->profiles = $profiles;
  }
  
  public function getProfiles()
  {
    return $this->profiles;
  }
  
  public function setStarred($starred)
  {
    $this->starred = $starred;
  }
  
  public function getStarred()
  {
    return $this->starred;
  }
  
  public function setWebsiteUrl($websiteUrl)
  {
    $this->websiteUrl = $websiteUrl;
  }
  
  public function getWebsiteUrl()
  {
    return $this->websiteUrl;
  }
}


class_alias(WebPropertySummary::class, 'Google_Service_Analytics_WebPropertySummary');
