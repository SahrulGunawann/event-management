<?php


namespace Google\Service\ContainerAnalysis;

class BuildOccurrence extends \Google\Model
{
  protected $inTotoSlsaProvenanceV1Type = InTotoSlsaProvenanceV1::class;
  protected $inTotoSlsaProvenanceV1DataType = '';
  protected $intotoProvenanceType = InTotoProvenance::class;
  protected $intotoProvenanceDataType = '';
  protected $intotoStatementType = InTotoStatement::class;
  protected $intotoStatementDataType = '';
  protected $provenanceType = BuildProvenance::class;
  protected $provenanceDataType = '';
  
  public $provenanceBytes;

  
  public function setInTotoSlsaProvenanceV1(InTotoSlsaProvenanceV1 $inTotoSlsaProvenanceV1)
  {
    $this->inTotoSlsaProvenanceV1 = $inTotoSlsaProvenanceV1;
  }
  
  public function getInTotoSlsaProvenanceV1()
  {
    return $this->inTotoSlsaProvenanceV1;
  }
  
  public function setIntotoProvenance(InTotoProvenance $intotoProvenance)
  {
    $this->intotoProvenance = $intotoProvenance;
  }
  
  public function getIntotoProvenance()
  {
    return $this->intotoProvenance;
  }
  
  public function setIntotoStatement(InTotoStatement $intotoStatement)
  {
    $this->intotoStatement = $intotoStatement;
  }
  
  public function getIntotoStatement()
  {
    return $this->intotoStatement;
  }
  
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


class_alias(BuildOccurrence::class, 'Google_Service_ContainerAnalysis_BuildOccurrence');
