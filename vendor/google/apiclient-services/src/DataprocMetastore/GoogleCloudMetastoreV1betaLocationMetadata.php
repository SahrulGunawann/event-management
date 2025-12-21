<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1betaLocationMetadata extends \Google\Collection
{
  protected $collection_key = 'supportedHiveMetastoreVersions';
  protected $customRegionMetadataType = GoogleCloudMetastoreV1betaCustomRegionMetadata::class;
  protected $customRegionMetadataDataType = 'array';
  protected $multiRegionMetadataType = GoogleCloudMetastoreV1betaMultiRegionMetadata::class;
  protected $multiRegionMetadataDataType = '';
  protected $supportedHiveMetastoreVersionsType = GoogleCloudMetastoreV1betaHiveMetastoreVersion::class;
  protected $supportedHiveMetastoreVersionsDataType = 'array';

  
  public function setCustomRegionMetadata($customRegionMetadata)
  {
    $this->customRegionMetadata = $customRegionMetadata;
  }
  
  public function getCustomRegionMetadata()
  {
    return $this->customRegionMetadata;
  }
  
  public function setMultiRegionMetadata(GoogleCloudMetastoreV1betaMultiRegionMetadata $multiRegionMetadata)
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


class_alias(GoogleCloudMetastoreV1betaLocationMetadata::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1betaLocationMetadata');
