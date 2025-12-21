<?php


namespace Google\Service\Storage;

class Bucket extends \Google\Collection
{
  protected $collection_key = 'defaultObjectAcl';
  protected $aclType = BucketAccessControl::class;
  protected $aclDataType = 'array';
  protected $autoclassType = BucketAutoclass::class;
  protected $autoclassDataType = '';
  protected $billingType = BucketBilling::class;
  protected $billingDataType = '';
  protected $corsType = BucketCors::class;
  protected $corsDataType = 'array';
  protected $customPlacementConfigType = BucketCustomPlacementConfig::class;
  protected $customPlacementConfigDataType = '';
  
  public $defaultEventBasedHold;
  protected $defaultObjectAclType = ObjectAccessControl::class;
  protected $defaultObjectAclDataType = 'array';
  protected $encryptionType = BucketEncryption::class;
  protected $encryptionDataType = '';
  
  public $etag;
  
  public $generation;
  
  public $hardDeleteTime;
  protected $hierarchicalNamespaceType = BucketHierarchicalNamespace::class;
  protected $hierarchicalNamespaceDataType = '';
  protected $iamConfigurationType = BucketIamConfiguration::class;
  protected $iamConfigurationDataType = '';
  
  public $id;
  protected $ipFilterType = BucketIpFilter::class;
  protected $ipFilterDataType = '';
  
  public $kind;
  
  public $labels;
  protected $lifecycleType = BucketLifecycle::class;
  protected $lifecycleDataType = '';
  
  public $location;
  
  public $locationType;
  protected $loggingType = BucketLogging::class;
  protected $loggingDataType = '';
  
  public $metageneration;
  
  public $name;
  protected $objectRetentionType = BucketObjectRetention::class;
  protected $objectRetentionDataType = '';
  protected $ownerType = BucketOwner::class;
  protected $ownerDataType = '';
  
  public $projectNumber;
  protected $retentionPolicyType = BucketRetentionPolicy::class;
  protected $retentionPolicyDataType = '';
  
  public $rpo;
  
  public $satisfiesPZI;
  
  public $satisfiesPZS;
  
  public $selfLink;
  protected $softDeletePolicyType = BucketSoftDeletePolicy::class;
  protected $softDeletePolicyDataType = '';
  
  public $softDeleteTime;
  
  public $storageClass;
  
  public $timeCreated;
  
  public $updated;
  protected $versioningType = BucketVersioning::class;
  protected $versioningDataType = '';
  protected $websiteType = BucketWebsite::class;
  protected $websiteDataType = '';

  
  public function setAcl($acl)
  {
    $this->acl = $acl;
  }
  
  public function getAcl()
  {
    return $this->acl;
  }
  
  public function setAutoclass(BucketAutoclass $autoclass)
  {
    $this->autoclass = $autoclass;
  }
  
  public function getAutoclass()
  {
    return $this->autoclass;
  }
  
  public function setBilling(BucketBilling $billing)
  {
    $this->billing = $billing;
  }
  
  public function getBilling()
  {
    return $this->billing;
  }
  
  public function setCors($cors)
  {
    $this->cors = $cors;
  }
  
  public function getCors()
  {
    return $this->cors;
  }
  
  public function setCustomPlacementConfig(BucketCustomPlacementConfig $customPlacementConfig)
  {
    $this->customPlacementConfig = $customPlacementConfig;
  }
  
  public function getCustomPlacementConfig()
  {
    return $this->customPlacementConfig;
  }
  
  public function setDefaultEventBasedHold($defaultEventBasedHold)
  {
    $this->defaultEventBasedHold = $defaultEventBasedHold;
  }
  
  public function getDefaultEventBasedHold()
  {
    return $this->defaultEventBasedHold;
  }
  
  public function setDefaultObjectAcl($defaultObjectAcl)
  {
    $this->defaultObjectAcl = $defaultObjectAcl;
  }
  
  public function getDefaultObjectAcl()
  {
    return $this->defaultObjectAcl;
  }
  
  public function setEncryption(BucketEncryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setHardDeleteTime($hardDeleteTime)
  {
    $this->hardDeleteTime = $hardDeleteTime;
  }
  
  public function getHardDeleteTime()
  {
    return $this->hardDeleteTime;
  }
  
  public function setHierarchicalNamespace(BucketHierarchicalNamespace $hierarchicalNamespace)
  {
    $this->hierarchicalNamespace = $hierarchicalNamespace;
  }
  
  public function getHierarchicalNamespace()
  {
    return $this->hierarchicalNamespace;
  }
  
  public function setIamConfiguration(BucketIamConfiguration $iamConfiguration)
  {
    $this->iamConfiguration = $iamConfiguration;
  }
  
  public function getIamConfiguration()
  {
    return $this->iamConfiguration;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpFilter(BucketIpFilter $ipFilter)
  {
    $this->ipFilter = $ipFilter;
  }
  
  public function getIpFilter()
  {
    return $this->ipFilter;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLifecycle(BucketLifecycle $lifecycle)
  {
    $this->lifecycle = $lifecycle;
  }
  
  public function getLifecycle()
  {
    return $this->lifecycle;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
  
  public function setLogging(BucketLogging $logging)
  {
    $this->logging = $logging;
  }
  
  public function getLogging()
  {
    return $this->logging;
  }
  
  public function setMetageneration($metageneration)
  {
    $this->metageneration = $metageneration;
  }
  
  public function getMetageneration()
  {
    return $this->metageneration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObjectRetention(BucketObjectRetention $objectRetention)
  {
    $this->objectRetention = $objectRetention;
  }
  
  public function getObjectRetention()
  {
    return $this->objectRetention;
  }
  
  public function setOwner(BucketOwner $owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
  
  public function setRetentionPolicy(BucketRetentionPolicy $retentionPolicy)
  {
    $this->retentionPolicy = $retentionPolicy;
  }
  
  public function getRetentionPolicy()
  {
    return $this->retentionPolicy;
  }
  
  public function setRpo($rpo)
  {
    $this->rpo = $rpo;
  }
  
  public function getRpo()
  {
    return $this->rpo;
  }
  
  public function setSatisfiesPZI($satisfiesPZI)
  {
    $this->satisfiesPZI = $satisfiesPZI;
  }
  
  public function getSatisfiesPZI()
  {
    return $this->satisfiesPZI;
  }
  
  public function setSatisfiesPZS($satisfiesPZS)
  {
    $this->satisfiesPZS = $satisfiesPZS;
  }
  
  public function getSatisfiesPZS()
  {
    return $this->satisfiesPZS;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSoftDeletePolicy(BucketSoftDeletePolicy $softDeletePolicy)
  {
    $this->softDeletePolicy = $softDeletePolicy;
  }
  
  public function getSoftDeletePolicy()
  {
    return $this->softDeletePolicy;
  }
  
  public function setSoftDeleteTime($softDeleteTime)
  {
    $this->softDeleteTime = $softDeleteTime;
  }
  
  public function getSoftDeleteTime()
  {
    return $this->softDeleteTime;
  }
  
  public function setStorageClass($storageClass)
  {
    $this->storageClass = $storageClass;
  }
  
  public function getStorageClass()
  {
    return $this->storageClass;
  }
  
  public function setTimeCreated($timeCreated)
  {
    $this->timeCreated = $timeCreated;
  }
  
  public function getTimeCreated()
  {
    return $this->timeCreated;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
  
  public function setVersioning(BucketVersioning $versioning)
  {
    $this->versioning = $versioning;
  }
  
  public function getVersioning()
  {
    return $this->versioning;
  }
  
  public function setWebsite(BucketWebsite $website)
  {
    $this->website = $website;
  }
  
  public function getWebsite()
  {
    return $this->website;
  }
}


class_alias(Bucket::class, 'Google_Service_Storage_Bucket');
