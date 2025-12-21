<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryCloudStorageConditions extends \Google\Collection
{
  protected $collection_key = 'includedObjectAttributes';
  
  public $includedBucketAttributes;
  
  public $includedObjectAttributes;

  
  public function setIncludedBucketAttributes($includedBucketAttributes)
  {
    $this->includedBucketAttributes = $includedBucketAttributes;
  }
  
  public function getIncludedBucketAttributes()
  {
    return $this->includedBucketAttributes;
  }
  
  public function setIncludedObjectAttributes($includedObjectAttributes)
  {
    $this->includedObjectAttributes = $includedObjectAttributes;
  }
  
  public function getIncludedObjectAttributes()
  {
    return $this->includedObjectAttributes;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryCloudStorageConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryCloudStorageConditions');
