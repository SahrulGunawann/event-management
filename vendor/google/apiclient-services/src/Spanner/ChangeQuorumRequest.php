<?php


namespace Google\Service\Spanner;

class ChangeQuorumRequest extends \Google\Model
{
  
  public $etag;
  
  public $name;
  protected $quorumTypeType = QuorumType::class;
  protected $quorumTypeDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuorumType(QuorumType $quorumType)
  {
    $this->quorumType = $quorumType;
  }
  
  public function getQuorumType()
  {
    return $this->quorumType;
  }
}


class_alias(ChangeQuorumRequest::class, 'Google_Service_Spanner_ChangeQuorumRequest');
