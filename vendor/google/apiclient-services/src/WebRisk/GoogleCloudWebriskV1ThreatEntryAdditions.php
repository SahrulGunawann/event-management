<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1ThreatEntryAdditions extends \Google\Collection
{
  protected $collection_key = 'rawHashes';
  protected $rawHashesType = GoogleCloudWebriskV1RawHashes::class;
  protected $rawHashesDataType = 'array';
  protected $riceHashesType = GoogleCloudWebriskV1RiceDeltaEncoding::class;
  protected $riceHashesDataType = '';

  
  public function setRawHashes($rawHashes)
  {
    $this->rawHashes = $rawHashes;
  }
  
  public function getRawHashes()
  {
    return $this->rawHashes;
  }
  
  public function setRiceHashes(GoogleCloudWebriskV1RiceDeltaEncoding $riceHashes)
  {
    $this->riceHashes = $riceHashes;
  }
  
  public function getRiceHashes()
  {
    return $this->riceHashes;
  }
}


class_alias(GoogleCloudWebriskV1ThreatEntryAdditions::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1ThreatEntryAdditions');
