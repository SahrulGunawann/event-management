<?php


namespace Google\Service\ContainerAnalysis;

class InTotoStatement extends \Google\Collection
{
  protected $collection_key = 'subject';
  protected $internal_gapi_mappings = [
        "type" => "_type",
  ];
  
  public $type;
  
  public $predicateType;
  protected $provenanceType = InTotoProvenance::class;
  protected $provenanceDataType = '';
  protected $slsaProvenanceType = SlsaProvenance::class;
  protected $slsaProvenanceDataType = '';
  protected $slsaProvenanceZeroTwoType = SlsaProvenanceZeroTwo::class;
  protected $slsaProvenanceZeroTwoDataType = '';
  protected $subjectType = Subject::class;
  protected $subjectDataType = 'array';

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setPredicateType($predicateType)
  {
    $this->predicateType = $predicateType;
  }
  
  public function getPredicateType()
  {
    return $this->predicateType;
  }
  
  public function setProvenance(InTotoProvenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setSlsaProvenance(SlsaProvenance $slsaProvenance)
  {
    $this->slsaProvenance = $slsaProvenance;
  }
  
  public function getSlsaProvenance()
  {
    return $this->slsaProvenance;
  }
  
  public function setSlsaProvenanceZeroTwo(SlsaProvenanceZeroTwo $slsaProvenanceZeroTwo)
  {
    $this->slsaProvenanceZeroTwo = $slsaProvenanceZeroTwo;
  }
  
  public function getSlsaProvenanceZeroTwo()
  {
    return $this->slsaProvenanceZeroTwo;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(InTotoStatement::class, 'Google_Service_ContainerAnalysis_InTotoStatement');
