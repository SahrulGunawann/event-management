<?php


namespace Google\Service\ContainerAnalysis;

class SbomReferenceIntotoPayload extends \Google\Collection
{
  protected $collection_key = 'subject';
  protected $internal_gapi_mappings = [
        "type" => "_type",
  ];
  
  public $type;
  protected $predicateDataType = '';
  
  public $predicateType;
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
  
  public function setPredicate(SbomReferenceIntotoPredicate $predicate)
  {
    $this->predicate = $predicate;
  }
  
  public function getPredicate()
  {
    return $this->predicate;
  }
  
  public function setPredicateType($predicateType)
  {
    $this->predicateType = $predicateType;
  }
  
  public function getPredicateType()
  {
    return $this->predicateType;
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


class_alias(SbomReferenceIntotoPayload::class, 'Google_Service_ContainerAnalysis_SbomReferenceIntotoPayload');
