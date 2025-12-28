<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryOtherCloudFilter extends \Google\Model
{
  protected $collectionType = GooglePrivacyDlpV2OtherCloudResourceCollection::class;
  protected $collectionDataType = '';
  protected $othersType = GooglePrivacyDlpV2AllOtherResources::class;
  protected $othersDataType = '';
  protected $singleResourceType = GooglePrivacyDlpV2OtherCloudSingleResourceReference::class;
  protected $singleResourceDataType = '';

  
  public function setCollection(GooglePrivacyDlpV2OtherCloudResourceCollection $collection)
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
  
  public function setSingleResource(GooglePrivacyDlpV2OtherCloudSingleResourceReference $singleResource)
  {
    $this->singleResource = $singleResource;
  }
  
  public function getSingleResource()
  {
    return $this->singleResource;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryOtherCloudFilter::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryOtherCloudFilter');
