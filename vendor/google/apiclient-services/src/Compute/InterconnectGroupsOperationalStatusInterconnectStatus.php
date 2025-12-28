<?php


namespace Google\Service\Compute;

class InterconnectGroupsOperationalStatusInterconnectStatus extends \Google\Model
{
  public const IS_ACTIVE_ACTIVE = 'ACTIVE';
  public const IS_ACTIVE_INACTIVE = 'INACTIVE';
  public const IS_ACTIVE_IS_ACTIVE_UNSPECIFIED = 'IS_ACTIVE_UNSPECIFIED';
  
  public $adminEnabled;
  protected $diagnosticsType = InterconnectDiagnostics::class;
  protected $diagnosticsDataType = '';
  
  public $interconnect;
  
  public $isActive;

  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
  }
  
  public function setDiagnostics(InterconnectDiagnostics $diagnostics)
  {
    $this->diagnostics = $diagnostics;
  }
  
  public function getDiagnostics()
  {
    return $this->diagnostics;
  }
  
  public function setInterconnect($interconnect)
  {
    $this->interconnect = $interconnect;
  }
  
  public function getInterconnect()
  {
    return $this->interconnect;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
}


class_alias(InterconnectGroupsOperationalStatusInterconnectStatus::class, 'Google_Service_Compute_InterconnectGroupsOperationalStatusInterconnectStatus');
