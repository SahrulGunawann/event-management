<?php


namespace Google\Service\DisplayVideo;

class CmHybridConfig extends \Google\Collection
{
  protected $collection_key = 'cmSyncableSiteIds';
  
  public $cmAccountId;
  
  public $cmAdvertiserIds;
  
  public $cmFloodlightConfigId;
  
  public $cmFloodlightLinkingAuthorized;
  
  public $cmSyncableSiteIds;
  
  public $dv360ToCmCostReportingEnabled;
  
  public $dv360ToCmDataSharingEnabled;

  
  public function setCmAccountId($cmAccountId)
  {
    $this->cmAccountId = $cmAccountId;
  }
  
  public function getCmAccountId()
  {
    return $this->cmAccountId;
  }
  
  public function setCmAdvertiserIds($cmAdvertiserIds)
  {
    $this->cmAdvertiserIds = $cmAdvertiserIds;
  }
  
  public function getCmAdvertiserIds()
  {
    return $this->cmAdvertiserIds;
  }
  
  public function setCmFloodlightConfigId($cmFloodlightConfigId)
  {
    $this->cmFloodlightConfigId = $cmFloodlightConfigId;
  }
  
  public function getCmFloodlightConfigId()
  {
    return $this->cmFloodlightConfigId;
  }
  
  public function setCmFloodlightLinkingAuthorized($cmFloodlightLinkingAuthorized)
  {
    $this->cmFloodlightLinkingAuthorized = $cmFloodlightLinkingAuthorized;
  }
  
  public function getCmFloodlightLinkingAuthorized()
  {
    return $this->cmFloodlightLinkingAuthorized;
  }
  
  public function setCmSyncableSiteIds($cmSyncableSiteIds)
  {
    $this->cmSyncableSiteIds = $cmSyncableSiteIds;
  }
  
  public function getCmSyncableSiteIds()
  {
    return $this->cmSyncableSiteIds;
  }
  
  public function setDv360ToCmCostReportingEnabled($dv360ToCmCostReportingEnabled)
  {
    $this->dv360ToCmCostReportingEnabled = $dv360ToCmCostReportingEnabled;
  }
  
  public function getDv360ToCmCostReportingEnabled()
  {
    return $this->dv360ToCmCostReportingEnabled;
  }
  
  public function setDv360ToCmDataSharingEnabled($dv360ToCmDataSharingEnabled)
  {
    $this->dv360ToCmDataSharingEnabled = $dv360ToCmDataSharingEnabled;
  }
  
  public function getDv360ToCmDataSharingEnabled()
  {
    return $this->dv360ToCmDataSharingEnabled;
  }
}


class_alias(CmHybridConfig::class, 'Google_Service_DisplayVideo_CmHybridConfig');
