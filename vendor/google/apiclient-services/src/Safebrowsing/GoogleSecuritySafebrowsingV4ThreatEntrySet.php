<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4ThreatEntrySet extends \Google\Model
{
  
  public $compressionType;
  protected $rawHashesType = GoogleSecuritySafebrowsingV4RawHashes::class;
  protected $rawHashesDataType = '';
  protected $rawIndicesType = GoogleSecuritySafebrowsingV4RawIndices::class;
  protected $rawIndicesDataType = '';
  protected $riceHashesType = GoogleSecuritySafebrowsingV4RiceDeltaEncoding::class;
  protected $riceHashesDataType = '';
  protected $riceIndicesType = GoogleSecuritySafebrowsingV4RiceDeltaEncoding::class;
  protected $riceIndicesDataType = '';

  
  public function setCompressionType($compressionType)
  {
    $this->compressionType = $compressionType;
  }
  
  public function getCompressionType()
  {
    return $this->compressionType;
  }
  
  public function setRawHashes(GoogleSecuritySafebrowsingV4RawHashes $rawHashes)
  {
    $this->rawHashes = $rawHashes;
  }
  
  public function getRawHashes()
  {
    return $this->rawHashes;
  }
  
  public function setRawIndices(GoogleSecuritySafebrowsingV4RawIndices $rawIndices)
  {
    $this->rawIndices = $rawIndices;
  }
  
  public function getRawIndices()
  {
    return $this->rawIndices;
  }
  
  public function setRiceHashes(GoogleSecuritySafebrowsingV4RiceDeltaEncoding $riceHashes)
  {
    $this->riceHashes = $riceHashes;
  }
  
  public function getRiceHashes()
  {
    return $this->riceHashes;
  }
  
  public function setRiceIndices(GoogleSecuritySafebrowsingV4RiceDeltaEncoding $riceIndices)
  {
    $this->riceIndices = $riceIndices;
  }
  
  public function getRiceIndices()
  {
    return $this->riceIndices;
  }
}


class_alias(GoogleSecuritySafebrowsingV4ThreatEntrySet::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4ThreatEntrySet');
