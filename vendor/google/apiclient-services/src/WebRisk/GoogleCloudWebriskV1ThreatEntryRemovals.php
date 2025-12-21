<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1ThreatEntryRemovals extends \Google\Model
{
  protected $rawIndicesType = GoogleCloudWebriskV1RawIndices::class;
  protected $rawIndicesDataType = '';
  protected $riceIndicesType = GoogleCloudWebriskV1RiceDeltaEncoding::class;
  protected $riceIndicesDataType = '';

  
  public function setRawIndices(GoogleCloudWebriskV1RawIndices $rawIndices)
  {
    $this->rawIndices = $rawIndices;
  }
  
  public function getRawIndices()
  {
    return $this->rawIndices;
  }
  
  public function setRiceIndices(GoogleCloudWebriskV1RiceDeltaEncoding $riceIndices)
  {
    $this->riceIndices = $riceIndices;
  }
  
  public function getRiceIndices()
  {
    return $this->riceIndices;
  }
}


class_alias(GoogleCloudWebriskV1ThreatEntryRemovals::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1ThreatEntryRemovals');
