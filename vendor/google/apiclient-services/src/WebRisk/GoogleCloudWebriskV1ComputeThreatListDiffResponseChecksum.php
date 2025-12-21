<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1ComputeThreatListDiffResponseChecksum extends \Google\Model
{
  
  public $sha256;

  
  public function setSha256($sha256)
  {
    $this->sha256 = $sha256;
  }
  
  public function getSha256()
  {
    return $this->sha256;
  }
}


class_alias(GoogleCloudWebriskV1ComputeThreatListDiffResponseChecksum::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1ComputeThreatListDiffResponseChecksum');
