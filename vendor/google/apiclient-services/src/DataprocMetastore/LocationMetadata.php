<?php


namespace Google\Service\DataprocMetastore;

class LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'supportedHiveMetastoreVersions';
  protected $customRegionMetadataType = CustomRegionMetadata::class;
  protected $customRegionMetadataDataType = 'array';
  protected $multiRegionMetadataType = MultiRegionMetadata::class;
  protected $multiRegionMetadataDataType = '';
  protected $supportedHiveMetastoreVersionsType = HiveMetastoreVersion::class;
  protected $supportedHiveMetastoreVersionsDataType = 'array';

  
  public function setCustomRegionMetadata($customRegionMetadata)
  {
    $this->customRegionMetadata = $customRegionMetadata;
  }
  
  public function getCustomRegionMetadata()
  {
    return $this->customRegionMetadata;
  }
  
  public function setMultiRegionMetadata(MultiRegionMetadata $multiRegionMetadata)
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


class_alias(LocationMetadata::class, 'Google_Service_DataprocMetastore_LocationMetadata');
