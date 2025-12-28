<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1beta1BuildDetails extends \Google\Model
{
  protected $provenanceType = BuildProvenance::class;
  protected $provenanceDataType = '';
  public $provenanceBytes;

  
  public function setProvenance(BuildProvenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  public function setProvenanceBytes($provenanceBytes)
  {
    $this->provenanceBytes = $provenanceBytes;
  }
  public function getProvenanceBytes()
  {
    return $this->provenanceBytes;
  }
}


class_alias(GrafeasV1beta1BuildDetails::class, 'Google_Service_ContainerAnalysis_GrafeasV1beta1BuildDetails');
