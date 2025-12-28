<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTemplate extends \Google\Collection
{
  
  public const VISIBILITY_VISIBILITY_UNSPECIFIED = 'VISIBILITY_UNSPECIFIED';
  
  public const VISIBILITY_PRIVATE = 'PRIVATE';
  
  public const VISIBILITY_SHARED = 'SHARED';
  
  public const VISIBILITY_PUBLIC = 'PUBLIC';
  protected $collection_key = 'tags';
  
  public $author;
  
  public $categories;
  protected $componentsType = GoogleCloudIntegrationsV1alphaTemplateComponent::class;
  protected $componentsDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $docLink;
  
  public $lastUsedTime;
  
  public $name;
  
  public $sharedWith;
  
  public $tags;
  protected $templateBundleType = GoogleCloudIntegrationsV1alphaTemplateBundle::class;
  protected $templateBundleDataType = '';
  
  public $updateTime;
  
  public $usageCount;
  
  public $usageInfo;
  
  public $visibility;

  
  public function setAuthor($author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setComponents($components)
  {
    $this->components = $components;
  }
  
  public function getComponents()
  {
    return $this->components;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocLink($docLink)
  {
    $this->docLink = $docLink;
  }
  
  public function getDocLink()
  {
    return $this->docLink;
  }
  
  public function setLastUsedTime($lastUsedTime)
  {
    $this->lastUsedTime = $lastUsedTime;
  }
  
  public function getLastUsedTime()
  {
    return $this->lastUsedTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSharedWith($sharedWith)
  {
    $this->sharedWith = $sharedWith;
  }
  
  public function getSharedWith()
  {
    return $this->sharedWith;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTemplateBundle(GoogleCloudIntegrationsV1alphaTemplateBundle $templateBundle)
  {
    $this->templateBundle = $templateBundle;
  }
  
  public function getTemplateBundle()
  {
    return $this->templateBundle;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUsageCount($usageCount)
  {
    $this->usageCount = $usageCount;
  }
  
  public function getUsageCount()
  {
    return $this->usageCount;
  }
  
  public function setUsageInfo($usageInfo)
  {
    $this->usageInfo = $usageInfo;
  }
  
  public function getUsageInfo()
  {
    return $this->usageInfo;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaTemplate::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTemplate');
