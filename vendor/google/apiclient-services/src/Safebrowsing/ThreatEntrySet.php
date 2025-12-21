<?php


namespace Google\Service\Safebrowsing;

class ThreatEntrySet extends \Google\Model
{
  
  public $compressionType;
  protected $rawHashesType = RawHashes::class;
  protected $rawHashesDataType = '';
  public $rawHashes;
  protected $rawIndicesType = RawIndices::class;
  protected $rawIndicesDataType = '';
  public $rawIndices;
  protected $riceHashesType = RiceDeltaEncoding::class;
  protected $riceHashesDataType = '';
  public $riceHashes;
  protected $riceIndicesType = RiceDeltaEncoding::class;
  protected $riceIndicesDataType = '';
  public $riceIndices;

  
  public function setCompressionType($compressionType)
  {
    $this->compressionType = $compressionType;
  }
  
  public function getCompressionType()
  {
    return $this->compressionType;
  }
  
  public function setRawHashes(RawHashes $rawHashes)
  {
    $this->rawHashes = $rawHashes;
  }
  
  public function getRawHashes()
  {
    return $this->rawHashes;
  }
  
  public function setRawIndices(RawIndices $rawIndices)
  {
    $this->rawIndices = $rawIndices;
  }
  
  public function getRawIndices()
  {
    return $this->rawIndices;
  }
  
  public function setRiceHashes(RiceDeltaEncoding $riceHashes)
  {
    $this->riceHashes = $riceHashes;
  }
  
  public function getRiceHashes()
  {
    return $this->riceHashes;
  }
  
  public function setRiceIndices(RiceDeltaEncoding $riceIndices)
  {
    $this->riceIndices = $riceIndices;
  }
  
  public function getRiceIndices()
  {
    return $this->riceIndices;
  }
}


class_alias(ThreatEntrySet::class, 'Google_Service_Safebrowsing_ThreatEntrySet');
