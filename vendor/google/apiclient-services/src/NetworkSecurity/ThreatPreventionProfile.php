<?php


namespace Google\Service\NetworkSecurity;

class ThreatPreventionProfile extends \Google\Collection
{
  protected $collection_key = 'threatOverrides';
  protected $antivirusOverridesType = AntivirusOverride::class;
  protected $antivirusOverridesDataType = 'array';
  protected $severityOverridesType = SeverityOverride::class;
  protected $severityOverridesDataType = 'array';
  protected $threatOverridesType = ThreatOverride::class;
  protected $threatOverridesDataType = 'array';

  
  public function setAntivirusOverrides($antivirusOverrides)
  {
    $this->antivirusOverrides = $antivirusOverrides;
  }
  
  public function getAntivirusOverrides()
  {
    return $this->antivirusOverrides;
  }
  
  public function setSeverityOverrides($severityOverrides)
  {
    $this->severityOverrides = $severityOverrides;
  }
  
  public function getSeverityOverrides()
  {
    return $this->severityOverrides;
  }
  
  public function setThreatOverrides($threatOverrides)
  {
    $this->threatOverrides = $threatOverrides;
  }
  
  public function getThreatOverrides()
  {
    return $this->threatOverrides;
  }
}


class_alias(ThreatPreventionProfile::class, 'Google_Service_NetworkSecurity_ThreatPreventionProfile');
