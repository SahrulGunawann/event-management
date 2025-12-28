<?php


namespace Google\Service\ContainerAnalysis;

class SlsaProvenanceV1 extends \Google\Model
{
  protected $buildDefinitionType = BuildDefinition::class;
  protected $buildDefinitionDataType = '';
  protected $runDetailsType = RunDetails::class;
  protected $runDetailsDataType = '';

  
  public function setBuildDefinition(BuildDefinition $buildDefinition)
  {
    $this->buildDefinition = $buildDefinition;
  }
  
  public function getBuildDefinition()
  {
    return $this->buildDefinition;
  }
  
  public function setRunDetails(RunDetails $runDetails)
  {
    $this->runDetails = $runDetails;
  }
  
  public function getRunDetails()
  {
    return $this->runDetails;
  }
}


class_alias(SlsaProvenanceV1::class, 'Google_Service_ContainerAnalysis_SlsaProvenanceV1');
