<?php


namespace Google\Service\Spanner;

class QuorumInfo extends \Google\Model
{
  
  public const INITIATOR_INITIATOR_UNSPECIFIED = 'INITIATOR_UNSPECIFIED';
  
  public const INITIATOR_GOOGLE = 'GOOGLE';
  
  public const INITIATOR_USER = 'USER';
  
  public $etag;
  
  public $initiator;
  protected $quorumTypeType = QuorumType::class;
  protected $quorumTypeDataType = '';
  
  public $startTime;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInitiator($initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setQuorumType(QuorumType $quorumType)
  {
    $this->quorumType = $quorumType;
  }
  
  public function getQuorumType()
  {
    return $this->quorumType;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(QuorumInfo::class, 'Google_Service_Spanner_QuorumInfo');
