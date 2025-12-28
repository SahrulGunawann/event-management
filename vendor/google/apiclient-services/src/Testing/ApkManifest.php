<?php


namespace Google\Service\Testing;

class ApkManifest extends \Google\Collection
{
  protected $collection_key = 'usesPermissionTags';
  
  public $applicationLabel;
  protected $intentFiltersType = IntentFilter::class;
  protected $intentFiltersDataType = 'array';
  
  public $maxSdkVersion;
  protected $metadataType = Metadata::class;
  protected $metadataDataType = 'array';
  
  public $minSdkVersion;
  
  public $packageName;
  protected $servicesType = Service::class;
  protected $servicesDataType = 'array';
  
  public $targetSdkVersion;
  protected $usesFeatureType = UsesFeature::class;
  protected $usesFeatureDataType = 'array';
  
  public $usesPermission;
  protected $usesPermissionTagsType = UsesPermissionTag::class;
  protected $usesPermissionTagsDataType = 'array';
  
  public $versionCode;
  
  public $versionName;

  
  public function setApplicationLabel($applicationLabel)
  {
    $this->applicationLabel = $applicationLabel;
  }
  
  public function getApplicationLabel()
  {
    return $this->applicationLabel;
  }
  
  public function setIntentFilters($intentFilters)
  {
    $this->intentFilters = $intentFilters;
  }
  
  public function getIntentFilters()
  {
    return $this->intentFilters;
  }
  
  public function setMaxSdkVersion($maxSdkVersion)
  {
    $this->maxSdkVersion = $maxSdkVersion;
  }
  
  public function getMaxSdkVersion()
  {
    return $this->maxSdkVersion;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMinSdkVersion($minSdkVersion)
  {
    $this->minSdkVersion = $minSdkVersion;
  }
  
  public function getMinSdkVersion()
  {
    return $this->minSdkVersion;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
  
  public function setTargetSdkVersion($targetSdkVersion)
  {
    $this->targetSdkVersion = $targetSdkVersion;
  }
  
  public function getTargetSdkVersion()
  {
    return $this->targetSdkVersion;
  }
  
  public function setUsesFeature($usesFeature)
  {
    $this->usesFeature = $usesFeature;
  }
  
  public function getUsesFeature()
  {
    return $this->usesFeature;
  }
  
  public function setUsesPermission($usesPermission)
  {
    $this->usesPermission = $usesPermission;
  }
  
  public function getUsesPermission()
  {
    return $this->usesPermission;
  }
  
  public function setUsesPermissionTags($usesPermissionTags)
  {
    $this->usesPermissionTags = $usesPermissionTags;
  }
  
  public function getUsesPermissionTags()
  {
    return $this->usesPermissionTags;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
  
  public function setVersionName($versionName)
  {
    $this->versionName = $versionName;
  }
  
  public function getVersionName()
  {
    return $this->versionName;
  }
}


class_alias(ApkManifest::class, 'Google_Service_Testing_ApkManifest');
