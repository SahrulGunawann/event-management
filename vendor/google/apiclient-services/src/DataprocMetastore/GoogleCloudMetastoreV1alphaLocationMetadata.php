<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1alphaLocationMetadata extends \Google\Collection
{
  protected $collection_key = 'supportedHiveMetastoreVersions';
  protected $customRegionMetadataType = GoogleCloudMetastoreV1alphaCustomRegionMetadata::class;
  protected $customRegionMetadataDataType = 'array';
  protected $multiRegionMetadataType = GoogleCloudMetastoreV1alphaMultiRegionMetadata::class;
  protected $multiRegionMetadataDataType = '';
  protected $supportedHiveMetastoreVersionsType = GoogleCloudMetastoreV1alphaHiveMetastoreVersion::class;
  protected $supportedHiveMetastoreVersionsDataType = 'array';

  
  public function setCustomRegionMetadata($customRegionMetadata)
  {
    $this->customRegionMetadata = $customRegionMetadata;
  }
  
  public function getCustomRegionMetadata()
  {
    return $this->customRegionMetadata;
  }
  
  public function setMultiRegionMetadata(GoogleCloudMetastoreV1alphaMultiRegionMetadata $multiRegionMetadata)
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


class_alias(GoogleCloudMetastoreV1alphaLocationMetadata::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1alphaLocationMetadata');
