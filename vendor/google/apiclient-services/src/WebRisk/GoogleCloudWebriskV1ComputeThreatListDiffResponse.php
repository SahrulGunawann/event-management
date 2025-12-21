<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1ComputeThreatListDiffResponse extends \Google\Model
{
  
  public const RESPONSE_TYPE_RESPONSE_TYPE_UNSPECIFIED = 'RESPONSE_TYPE_UNSPECIFIED';
  
  public const RESPONSE_TYPE_DIFF = 'DIFF';
  
  public const RESPONSE_TYPE_RESET = 'RESET';
  protected $additionsType = GoogleCloudWebriskV1ThreatEntryAdditions::class;
  protected $additionsDataType = '';
  protected $checksumType = GoogleCloudWebriskV1ComputeThreatListDiffResponseChecksum::class;
  protected $checksumDataType = '';
  
  public $newVersionToken;
  
  public $recommendedNextDiff;
  protected $removalsType = GoogleCloudWebriskV1ThreatEntryRemovals::class;
  protected $removalsDataType = '';
  
  public $responseType;

  
  public function setAdditions(GoogleCloudWebriskV1ThreatEntryAdditions $additions)
  {
    $this->additions = $additions;
  }
  
  public function getAdditions()
  {
    return $this->additions;
  }
  
  public function setChecksum(GoogleCloudWebriskV1ComputeThreatListDiffResponseChecksum $checksum)
  {
    $this->checksum = $checksum;
  }
  
  public function getChecksum()
  {
    return $this->checksum;
  }
  
  public function setNewVersionToken($newVersionToken)
  {
    $this->newVersionToken = $newVersionToken;
  }
  
  public function getNewVersionToken()
  {
    return $this->newVersionToken;
  }
  
  public function setRecommendedNextDiff($recommendedNextDiff)
  {
    $this->recommendedNextDiff = $recommendedNextDiff;
  }
  
  public function getRecommendedNextDiff()
  {
    return $this->recommendedNextDiff;
  }
  
  public function setRemovals(GoogleCloudWebriskV1ThreatEntryRemovals $removals)
  {
    $this->removals = $removals;
  }
  
  public function getRemovals()
  {
    return $this->removals;
  }
  
  public function setResponseType($responseType)
  {
    $this->responseType = $responseType;
  }
  
  public function getResponseType()
  {
    return $this->responseType;
  }
}


class_alias(GoogleCloudWebriskV1ComputeThreatListDiffResponse::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1ComputeThreatListDiffResponse');
