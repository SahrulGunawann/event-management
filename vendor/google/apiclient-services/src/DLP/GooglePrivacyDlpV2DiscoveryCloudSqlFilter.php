<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryCloudSqlFilter extends \Google\Model
{
  protected $collectionType = GooglePrivacyDlpV2DatabaseResourceCollection::class;
  protected $collectionDataType = '';
  protected $databaseResourceReferenceType = GooglePrivacyDlpV2DatabaseResourceReference::class;
  protected $databaseResourceReferenceDataType = '';
  protected $othersType = GooglePrivacyDlpV2AllOtherDatabaseResources::class;
  protected $othersDataType = '';

  
  public function setCollection(GooglePrivacyDlpV2DatabaseResourceCollection $collection)
  {
    $this->collection = $collection;
  }
  
  public function getCollection()
  {
    return $this->collection;
  }
  
  public function setDatabaseResourceReference(GooglePrivacyDlpV2DatabaseResourceReference $databaseResourceReference)
  {
    $this->databaseResourceReference = $databaseResourceReference;
  }
  
  public function getDatabaseResourceReference()
  {
    return $this->databaseResourceReference;
  }
  
  public function setOthers(GooglePrivacyDlpV2AllOtherDatabaseResources $others)
  {
    $this->others = $others;
  }
  
  public function getOthers()
  {
    return $this->others;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryCloudSqlFilter::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryCloudSqlFilter');
