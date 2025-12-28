<?php


namespace Google\Service\CCAIPlatform;

class PrivateAccess extends \Google\Collection
{
  protected $collection_key = 'ingressSettings';
  protected $egressSettingsType = Component::class;
  protected $egressSettingsDataType = 'array';
  protected $ingressSettingsType = Component::class;
  protected $ingressSettingsDataType = 'array';
  protected $pscSettingType = PscSetting::class;
  protected $pscSettingDataType = '';

  
  public function setEgressSettings($egressSettings)
  {
    $this->egressSettings = $egressSettings;
  }
  
  public function getEgressSettings()
  {
    return $this->egressSettings;
  }
  
  public function setIngressSettings($ingressSettings)
  {
    $this->ingressSettings = $ingressSettings;
  }
  
  public function getIngressSettings()
  {
    return $this->ingressSettings;
  }
  
  public function setPscSetting(PscSetting $pscSetting)
  {
    $this->pscSetting = $pscSetting;
  }
  
  public function getPscSetting()
  {
    return $this->pscSetting;
  }
}


class_alias(PrivateAccess::class, 'Google_Service_CCAIPlatform_PrivateAccess');
