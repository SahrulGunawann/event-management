<?php


namespace Google\Service\Compute;

class BackendServiceHAPolicy extends \Google\Model
{
  public const FAST_IPM_OVE_DISABLED = 'DISABLED';
  public const FAST_IPM_OVE_GARP_RA = 'GARP_RA';
  
  public $fastIPMove;
  protected $leaderType = BackendServiceHAPolicyLeader::class;
  protected $leaderDataType = '';

  
  public function setFastIPMove($fastIPMove)
  {
    $this->fastIPMove = $fastIPMove;
  }
  
  public function getFastIPMove()
  {
    return $this->fastIPMove;
  }
  
  public function setLeader(BackendServiceHAPolicyLeader $leader)
  {
    $this->leader = $leader;
  }
  
  public function getLeader()
  {
    return $this->leader;
  }
}


class_alias(BackendServiceHAPolicy::class, 'Google_Service_Compute_BackendServiceHAPolicy');
