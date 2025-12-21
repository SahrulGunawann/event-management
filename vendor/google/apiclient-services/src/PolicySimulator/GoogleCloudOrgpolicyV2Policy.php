<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudOrgpolicyV2Policy extends \Google\Model
{
  protected $alternateType = GoogleCloudOrgpolicyV2AlternatePolicySpec::class;
  protected $alternateDataType = '';
  protected $dryRunSpecType = GoogleCloudOrgpolicyV2PolicySpec::class;
  protected $dryRunSpecDataType = '';
  
  public $etag;
  
  public $name;
  protected $specType = GoogleCloudOrgpolicyV2PolicySpec::class;
  protected $specDataType = '';

  
  public function setAlternate(GoogleCloudOrgpolicyV2AlternatePolicySpec $alternate)
  {
    $this->alternate = $alternate;
  }
  
  public function getAlternate()
  {
    return $this->alternate;
  }
  
  public function setDryRunSpec(GoogleCloudOrgpolicyV2PolicySpec $dryRunSpec)
  {
    $this->dryRunSpec = $dryRunSpec;
  }
  
  public function getDryRunSpec()
  {
    return $this->dryRunSpec;
  }
  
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
  
  public function setSpec(GoogleCloudOrgpolicyV2PolicySpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(GoogleCloudOrgpolicyV2Policy::class, 'Google_Service_PolicySimulator_GoogleCloudOrgpolicyV2Policy');
