<?php


namespace Google\Service\Compute;

class InstanceSettings extends \Google\Model
{
  
  public $fingerprint;
  
  public $kind;
  protected $metadataType = InstanceSettingsMetadata::class;
  protected $metadataDataType = '';
  
  public $zone;

  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetadata(InstanceSettingsMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(InstanceSettings::class, 'Google_Service_Compute_InstanceSettings');
