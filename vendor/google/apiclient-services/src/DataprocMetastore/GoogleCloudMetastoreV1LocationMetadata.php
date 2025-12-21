<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'supportedHiveMetastoreVersions';
  protected $customRegionMetadataType = GoogleCloudMetastoreV1CustomRegionMetadata::class;
  protected $customRegionMetadataDataType = 'array';
  protected $multiRegionMetadataType = GoogleCloudMetastoreV1MultiRegionMetadata::class;
  protected $multiRegionMetadataDataType = '';
  protected $supportedHiveMetastoreVersionsType = GoogleCloudMetastoreV1HiveMetastoreVersion::class;
  protected $supportedHiveMetastoreVersionsDataType = 'array';

  
  public function setCustomRegionMetadata($customRegionMetadata)
  {
    $this->customRegionMetadata = $customRegionMetadata;
  }
  
  public function getCustomRegionMetadata()
  {
    return $this->customRegionMetadata;
  }
  
  public function setMultiRegionMetadata(GoogleCloudMetastoreV1MultiRegionMetadata $multiRegionMetadata)
  {
    $this->multiRegionMetadata = $multiRegionMetadata;
  }
  
  public function getMultiRegionMetadata()
  {
    return $this->multiRegionMetadata;
  }
  
  public function setSupportedHiveMetastoreVersions($supportedHiveMetastoreVersions)
  {
    $this->supportedHiveMetastoreVersions = $supportedHiveMetastoreVersions;
  }
  
  public function getSupportedHiveMetastoreVersions()
  {
    return $this->supportedHiveMetastoreVersions;
  }
}


class_alias(GoogleCloudMetastoreV1LocationMetadata::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1LocationMetadata');
