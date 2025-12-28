<?php


namespace Google\Service\CloudAsset;

class ResourceSearchResult extends \Google\Collection
{
  protected $collection_key = 'versionedResources';
  
  public $additionalAttributes;
  
  public $assetType;
  protected $attachedResourcesType = AttachedResource::class;
  protected $attachedResourcesDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $effectiveTagsType = EffectiveTagDetails::class;
  protected $effectiveTagsDataType = 'array';
  protected $enrichmentsType = AssetEnrichment::class;
  protected $enrichmentsDataType = 'array';
  
  public $folders;
  
  public $kmsKey;
  
  public $kmsKeys;
  
  public $labels;
  
  public $location;
  
  public $name;
  
  public $networkTags;
  
  public $organization;
  
  public $parentAssetType;
  
  public $parentFullResourceName;
  
  public $project;
  protected $relationshipsType = RelatedResources::class;
  protected $relationshipsDataType = 'map';
  
  public $sccSecurityMarks;
  
  public $state;
  
  public $tagKeys;
  
  public $tagValueIds;
  
  public $tagValues;
  protected $tagsType = Tag::class;
  protected $tagsDataType = 'array';
  
  public $updateTime;
  protected $versionedResourcesType = VersionedResource::class;
  protected $versionedResourcesDataType = 'array';

  
  public function setAdditionalAttributes($additionalAttributes)
  {
    $this->additionalAttributes = $additionalAttributes;
  }
  
  public function getAdditionalAttributes()
  {
    return $this->additionalAttributes;
  }
  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setAttachedResources($attachedResources)
  {
    $this->attachedResources = $attachedResources;
  }
  
  public function getAttachedResources()
  {
    return $this->attachedResources;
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
  
  public function setEffectiveTags($effectiveTags)
  {
    $this->effectiveTags = $effectiveTags;
  }
  
  public function getEffectiveTags()
  {
    return $this->effectiveTags;
  }
  
  public function setEnrichments($enrichments)
  {
    $this->enrichments = $enrichments;
  }
  
  public function getEnrichments()
  {
    return $this->enrichments;
  }
  
  public function setFolders($folders)
  {
    $this->folders = $folders;
  }
  
  public function getFolders()
  {
    return $this->folders;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setKmsKeys($kmsKeys)
  {
    $this->kmsKeys = $kmsKeys;
  }
  
  public function getKmsKeys()
  {
    return $this->kmsKeys;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkTags($networkTags)
  {
    $this->networkTags = $networkTags;
  }
  
  public function getNetworkTags()
  {
    return $this->networkTags;
  }
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setParentAssetType($parentAssetType)
  {
    $this->parentAssetType = $parentAssetType;
  }
  
  public function getParentAssetType()
  {
    return $this->parentAssetType;
  }
  
  public function setParentFullResourceName($parentFullResourceName)
  {
    $this->parentFullResourceName = $parentFullResourceName;
  }
  
  public function getParentFullResourceName()
  {
    return $this->parentFullResourceName;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setRelationships($relationships)
  {
    $this->relationships = $relationships;
  }
  
  public function getRelationships()
  {
    return $this->relationships;
  }
  
  public function setSccSecurityMarks($sccSecurityMarks)
  {
    $this->sccSecurityMarks = $sccSecurityMarks;
  }
  
  public function getSccSecurityMarks()
  {
    return $this->sccSecurityMarks;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTagKeys($tagKeys)
  {
    $this->tagKeys = $tagKeys;
  }
  
  public function getTagKeys()
  {
    return $this->tagKeys;
  }
  
  public function setTagValueIds($tagValueIds)
  {
    $this->tagValueIds = $tagValueIds;
  }
  
  public function getTagValueIds()
  {
    return $this->tagValueIds;
  }
  
  public function setTagValues($tagValues)
  {
    $this->tagValues = $tagValues;
  }
  
  public function getTagValues()
  {
    return $this->tagValues;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersionedResources($versionedResources)
  {
    $this->versionedResources = $versionedResources;
  }
  
  public function getVersionedResources()
  {
    return $this->versionedResources;
  }
}


class_alias(ResourceSearchResult::class, 'Google_Service_CloudAsset_ResourceSearchResult');
