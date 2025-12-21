<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5HashList extends \Google\Model
{
  protected $additionsEightBytesType = GoogleSecuritySafebrowsingV5RiceDeltaEncoded64Bit::class;
  protected $additionsEightBytesDataType = '';
  protected $additionsFourBytesType = GoogleSecuritySafebrowsingV5RiceDeltaEncoded32Bit::class;
  protected $additionsFourBytesDataType = '';
  protected $additionsSixteenBytesType = GoogleSecuritySafebrowsingV5RiceDeltaEncoded128Bit::class;
  protected $additionsSixteenBytesDataType = '';
  protected $additionsThirtyTwoBytesType = GoogleSecuritySafebrowsingV5RiceDeltaEncoded256Bit::class;
  protected $additionsThirtyTwoBytesDataType = '';
  protected $compressedRemovalsType = GoogleSecuritySafebrowsingV5RiceDeltaEncoded32Bit::class;
  protected $compressedRemovalsDataType = '';
  protected $metadataType = GoogleSecuritySafebrowsingV5HashListMetadata::class;
  protected $metadataDataType = '';
  
  public $minimumWaitDuration;
  
  public $name;
  
  public $partialUpdate;
  
  public $sha256Checksum;
  
  public $version;

  
  public function setAdditionsEightBytes(GoogleSecuritySafebrowsingV5RiceDeltaEncoded64Bit $additionsEightBytes)
  {
    $this->additionsEightBytes = $additionsEightBytes;
  }
  
  public function getAdditionsEightBytes()
  {
    return $this->additionsEightBytes;
  }
  
  public function setAdditionsFourBytes(GoogleSecuritySafebrowsingV5RiceDeltaEncoded32Bit $additionsFourBytes)
  {
    $this->additionsFourBytes = $additionsFourBytes;
  }
  
  public function getAdditionsFourBytes()
  {
    return $this->additionsFourBytes;
  }
  
  public function setAdditionsSixteenBytes(GoogleSecuritySafebrowsingV5RiceDeltaEncoded128Bit $additionsSixteenBytes)
  {
    $this->additionsSixteenBytes = $additionsSixteenBytes;
  }
  
  public function getAdditionsSixteenBytes()
  {
    return $this->additionsSixteenBytes;
  }
  
  public function setAdditionsThirtyTwoBytes(GoogleSecuritySafebrowsingV5RiceDeltaEncoded256Bit $additionsThirtyTwoBytes)
  {
    $this->additionsThirtyTwoBytes = $additionsThirtyTwoBytes;
  }
  
  public function getAdditionsThirtyTwoBytes()
  {
    return $this->additionsThirtyTwoBytes;
  }
  
  public function setCompressedRemovals(GoogleSecuritySafebrowsingV5RiceDeltaEncoded32Bit $compressedRemovals)
  {
    $this->compressedRemovals = $compressedRemovals;
  }
  
  public function getCompressedRemovals()
  {
    return $this->compressedRemovals;
  }
  
  public function setMetadata(GoogleSecuritySafebrowsingV5HashListMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMinimumWaitDuration($minimumWaitDuration)
  {
    $this->minimumWaitDuration = $minimumWaitDuration;
  }
  
  public function getMinimumWaitDuration()
  {
    return $this->minimumWaitDuration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartialUpdate($partialUpdate)
  {
    $this->partialUpdate = $partialUpdate;
  }
  
  public function getPartialUpdate()
  {
    return $this->partialUpdate;
  }
  
  public function setSha256Checksum($sha256Checksum)
  {
    $this->sha256Checksum = $sha256Checksum;
  }
  
  public function getSha256Checksum()
  {
    return $this->sha256Checksum;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleSecuritySafebrowsingV5HashList::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5HashList');
