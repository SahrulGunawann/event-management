<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudOrgpolicyV2AlternatePolicySpec extends \Google\Model
{
  
  public $launch;
  protected $specType = GoogleCloudOrgpolicyV2PolicySpec::class;
  protected $specDataType = '';

  
  public function setLaunch($launch)
  {
    $this->launch = $launch;
  }
  
  public function getLaunch()
  {
    return $this->launch;
  }
  
  public function setSpec(GoogleCloudOrgpolicyV2PolicySpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(GoogleCloudOrgpolicyV2AlternatePolicySpec::class, 'Google_Service_PolicySimulator_GoogleCloudOrgpolicyV2AlternatePolicySpec');
