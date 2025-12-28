<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryCloudStorageFilter extends \Google\Model
{
  protected $cloudStorageResourceReferenceType = GooglePrivacyDlpV2CloudStorageResourceReference::class;
  protected $cloudStorageResourceReferenceDataType = '';
  protected $collectionType = GooglePrivacyDlpV2FileStoreCollection::class;
  protected $collectionDataType = '';
  protected $othersType = GooglePrivacyDlpV2AllOtherResources::class;
  protected $othersDataType = '';

  
  public function setCloudStorageResourceReference(GooglePrivacyDlpV2CloudStorageResourceReference $cloudStorageResourceReference)
  {
    $this->cloudStorageResourceReference = $cloudStorageResourceReference;
  }
  
  public function getCloudStorageResourceReference()
  {
    return $this->cloudStorageResourceReference;
  }
  
  public function setCollection(GooglePrivacyDlpV2FileStoreCollection $collection)
  {
    $this->collection = $collection;
  }
  
  public function getCollection()
  {
    return $this->collection;
  }
  
  public function setOthers(GooglePrivacyDlpV2AllOtherResources $others)
  {
    $this->others = $others;
  }
  
  public function getOthers()
  {
    return $this->others;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryCloudStorageFilter::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryCloudStorageFilter');
