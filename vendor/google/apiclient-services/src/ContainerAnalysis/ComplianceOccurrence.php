<?php


namespace Google\Service\ContainerAnalysis;

class ComplianceOccurrence extends \Google\Collection
{
  protected $collection_key = 'nonCompliantFiles';
  
  public $nonComplianceReason;
  protected $nonCompliantFilesType = NonCompliantFile::class;
  protected $nonCompliantFilesDataType = 'array';
  protected $versionType = ComplianceVersion::class;
  protected $versionDataType = '';

  
  public function setNonComplianceReason($nonComplianceReason)
  {
    $this->nonComplianceReason = $nonComplianceReason;
  }
  
  public function getNonComplianceReason()
  {
    return $this->nonComplianceReason;
  }
  
  public function setNonCompliantFiles($nonCompliantFiles)
  {
    $this->nonCompliantFiles = $nonCompliantFiles;
  }
  
  public function getNonCompliantFiles()
  {
    return $this->nonCompliantFiles;
  }
  
  public function setVersion(ComplianceVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ComplianceOccurrence::class, 'Google_Service_ContainerAnalysis_ComplianceOccurrence');
