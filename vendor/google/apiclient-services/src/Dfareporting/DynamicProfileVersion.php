<?php


namespace Google\Service\Dfareporting;

class DynamicProfileVersion extends \Google\Collection
{
  protected $collection_key = 'dynamicProfileFeedSettings';
  protected $dynamicProfileFeedSettingsType = DynamicProfileFeedSettings::class;
  protected $dynamicProfileFeedSettingsDataType = 'array';
  
  public $versionId;

  
  public function setDynamicProfileFeedSettings($dynamicProfileFeedSettings)
  {
    $this->dynamicProfileFeedSettings = $dynamicProfileFeedSettings;
  }
  
  public function getDynamicProfileFeedSettings()
  {
    return $this->dynamicProfileFeedSettings;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(DynamicProfileVersion::class, 'Google_Service_Dfareporting_DynamicProfileVersion');
