<?php


namespace Google\Service\AndroidPublisher;

class ApkSet extends \Google\Collection
{
  protected $collection_key = 'apkDescription';
  protected $apkDescriptionType = ApkDescription::class;
  protected $apkDescriptionDataType = 'array';
  protected $moduleMetadataType = ModuleMetadata::class;
  protected $moduleMetadataDataType = '';

  
  public function setApkDescription($apkDescription)
  {
    $this->apkDescription = $apkDescription;
  }
  
  public function getApkDescription()
  {
    return $this->apkDescription;
  }
  
  public function setModuleMetadata(ModuleMetadata $moduleMetadata)
  {
    $this->moduleMetadata = $moduleMetadata;
  }
  
  public function getModuleMetadata()
  {
    return $this->moduleMetadata;
  }
}


class_alias(ApkSet::class, 'Google_Service_AndroidPublisher_ApkSet');
