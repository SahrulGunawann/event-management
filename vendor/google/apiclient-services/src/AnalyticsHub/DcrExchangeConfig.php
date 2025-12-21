<?php


namespace Google\Service\AnalyticsHub;

class DcrExchangeConfig extends \Google\Model
{
  
  public $singleLinkedDatasetPerCleanroom;
  
  public $singleSelectedResourceSharingRestriction;

  
  public function setSingleLinkedDatasetPerCleanroom($singleLinkedDatasetPerCleanroom)
  {
    $this->singleLinkedDatasetPerCleanroom = $singleLinkedDatasetPerCleanroom;
  }
  
  public function getSingleLinkedDatasetPerCleanroom()
  {
    return $this->singleLinkedDatasetPerCleanroom;
  }
  
  public function setSingleSelectedResourceSharingRestriction($singleSelectedResourceSharingRestriction)
  {
    $this->singleSelectedResourceSharingRestriction = $singleSelectedResourceSharingRestriction;
  }
  
  public function getSingleSelectedResourceSharingRestriction()
  {
    return $this->singleSelectedResourceSharingRestriction;
  }
}


class_alias(DcrExchangeConfig::class, 'Google_Service_AnalyticsHub_DcrExchangeConfig');
