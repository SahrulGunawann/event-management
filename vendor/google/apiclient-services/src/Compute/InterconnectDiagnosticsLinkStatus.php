<?php


namespace Google\Service\Compute;

class InterconnectDiagnosticsLinkStatus extends \Google\Collection
{
  
  public const OPERATIONAL_STATUS_LINK_OPERATIONAL_STATUS_DOWN = 'LINK_OPERATIONAL_STATUS_DOWN';
  
  public const OPERATIONAL_STATUS_LINK_OPERATIONAL_STATUS_UP = 'LINK_OPERATIONAL_STATUS_UP';
  protected $collection_key = 'arpCaches';
  protected $arpCachesType = InterconnectDiagnosticsARPEntry::class;
  protected $arpCachesDataType = 'array';
  
  public $circuitId;
  
  public $googleDemarc;
  protected $lacpStatusType = InterconnectDiagnosticsLinkLACPStatus::class;
  protected $lacpStatusDataType = '';
  protected $macsecType = InterconnectDiagnosticsMacsecStatus::class;
  protected $macsecDataType = '';
  
  public $operationalStatus;
  protected $receivingOpticalPowerType = InterconnectDiagnosticsLinkOpticalPower::class;
  protected $receivingOpticalPowerDataType = '';
  protected $transmittingOpticalPowerType = InterconnectDiagnosticsLinkOpticalPower::class;
  protected $transmittingOpticalPowerDataType = '';

  
  public function setArpCaches($arpCaches)
  {
    $this->arpCaches = $arpCaches;
  }
  
  public function getArpCaches()
  {
    return $this->arpCaches;
  }
  
  public function setCircuitId($circuitId)
  {
    $this->circuitId = $circuitId;
  }
  
  public function getCircuitId()
  {
    return $this->circuitId;
  }
  
  public function setGoogleDemarc($googleDemarc)
  {
    $this->googleDemarc = $googleDemarc;
  }
  
  public function getGoogleDemarc()
  {
    return $this->googleDemarc;
  }
  
  public function setLacpStatus(InterconnectDiagnosticsLinkLACPStatus $lacpStatus)
  {
    $this->lacpStatus = $lacpStatus;
  }
  
  public function getLacpStatus()
  {
    return $this->lacpStatus;
  }
  
  public function setMacsec(InterconnectDiagnosticsMacsecStatus $macsec)
  {
    $this->macsec = $macsec;
  }
  
  public function getMacsec()
  {
    return $this->macsec;
  }
  
  public function setOperationalStatus($operationalStatus)
  {
    $this->operationalStatus = $operationalStatus;
  }
  
  public function getOperationalStatus()
  {
    return $this->operationalStatus;
  }
  
  public function setReceivingOpticalPower(InterconnectDiagnosticsLinkOpticalPower $receivingOpticalPower)
  {
    $this->receivingOpticalPower = $receivingOpticalPower;
  }
  
  public function getReceivingOpticalPower()
  {
    return $this->receivingOpticalPower;
  }
  
  public function setTransmittingOpticalPower(InterconnectDiagnosticsLinkOpticalPower $transmittingOpticalPower)
  {
    $this->transmittingOpticalPower = $transmittingOpticalPower;
  }
  
  public function getTransmittingOpticalPower()
  {
    return $this->transmittingOpticalPower;
  }
}


class_alias(InterconnectDiagnosticsLinkStatus::class, 'Google_Service_Compute_InterconnectDiagnosticsLinkStatus');
