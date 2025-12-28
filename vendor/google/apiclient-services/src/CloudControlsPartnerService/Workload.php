<?php


namespace Google\Service\CloudControlsPartnerService;

class Workload extends \Google\Model
{
  
  public const PARTNER_PARTNER_UNSPECIFIED = 'PARTNER_UNSPECIFIED';
  
  public const PARTNER_PARTNER_LOCAL_CONTROLS_BY_S3NS = 'PARTNER_LOCAL_CONTROLS_BY_S3NS';
  
  public const PARTNER_PARTNER_SOVEREIGN_CONTROLS_BY_T_SYSTEMS = 'PARTNER_SOVEREIGN_CONTROLS_BY_T_SYSTEMS';
  
  public const PARTNER_PARTNER_SOVEREIGN_CONTROLS_BY_SIA_MINSAIT = 'PARTNER_SOVEREIGN_CONTROLS_BY_SIA_MINSAIT';
  
  public const PARTNER_PARTNER_SOVEREIGN_CONTROLS_BY_PSN = 'PARTNER_SOVEREIGN_CONTROLS_BY_PSN';
  
  public const PARTNER_PARTNER_SOVEREIGN_CONTROLS_BY_CNTXT = 'PARTNER_SOVEREIGN_CONTROLS_BY_CNTXT';
  
  public const PARTNER_PARTNER_SOVEREIGN_CONTROLS_BY_CNTXT_NO_EKM = 'PARTNER_SOVEREIGN_CONTROLS_BY_CNTXT_NO_EKM';
  
  public $createTime;
  
  public $folder;
  
  public $folderId;
  
  public $isOnboarded;
  
  public $keyManagementProjectId;
  
  public $location;
  
  public $name;
  
  public $partner;
  protected $workloadOnboardingStateType = WorkloadOnboardingState::class;
  protected $workloadOnboardingStateDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
  
  public function setFolderId($folderId)
  {
    $this->folderId = $folderId;
  }
  
  public function getFolderId()
  {
    return $this->folderId;
  }
  
  public function setIsOnboarded($isOnboarded)
  {
    $this->isOnboarded = $isOnboarded;
  }
  
  public function getIsOnboarded()
  {
    return $this->isOnboarded;
  }
  
  public function setKeyManagementProjectId($keyManagementProjectId)
  {
    $this->keyManagementProjectId = $keyManagementProjectId;
  }
  
  public function getKeyManagementProjectId()
  {
    return $this->keyManagementProjectId;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartner($partner)
  {
    $this->partner = $partner;
  }
  
  public function getPartner()
  {
    return $this->partner;
  }
  
  public function setWorkloadOnboardingState(WorkloadOnboardingState $workloadOnboardingState)
  {
    $this->workloadOnboardingState = $workloadOnboardingState;
  }
  
  public function getWorkloadOnboardingState()
  {
    return $this->workloadOnboardingState;
  }
}


class_alias(Workload::class, 'Google_Service_CloudControlsPartnerService_Workload');
