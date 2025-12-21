<?php


namespace Google\Service\ContainerAnalysis;

class WindowsUpdate extends \Google\Collection
{
  protected $collection_key = 'kbArticleIds';
  protected $categoriesType = Category::class;
  protected $categoriesDataType = 'array';
  
  public $description;
  protected $identityType = Identity::class;
  protected $identityDataType = '';
  
  public $kbArticleIds;
  
  public $lastPublishedTimestamp;
  
  public $supportUrl;
  
  public $title;

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIdentity(Identity $identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setKbArticleIds($kbArticleIds)
  {
    $this->kbArticleIds = $kbArticleIds;
  }
  
  public function getKbArticleIds()
  {
    return $this->kbArticleIds;
  }
  
  public function setLastPublishedTimestamp($lastPublishedTimestamp)
  {
    $this->lastPublishedTimestamp = $lastPublishedTimestamp;
  }
  
  public function getLastPublishedTimestamp()
  {
    return $this->lastPublishedTimestamp;
  }
  
  public function setSupportUrl($supportUrl)
  {
    $this->supportUrl = $supportUrl;
  }
  
  public function getSupportUrl()
  {
    return $this->supportUrl;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(WindowsUpdate::class, 'Google_Service_ContainerAnalysis_WindowsUpdate');
