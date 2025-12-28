<?php


namespace Google\Service\ContainerAnalysis;

class DiscoveryNote extends \Google\Model
{
  
  public const ANALYSIS_KIND_NOTE_KIND_UNSPECIFIED = 'NOTE_KIND_UNSPECIFIED';
  
  public const ANALYSIS_KIND_VULNERABILITY = 'VULNERABILITY';
  
  public const ANALYSIS_KIND_BUILD = 'BUILD';
  
  public const ANALYSIS_KIND_IMAGE = 'IMAGE';
  
  public const ANALYSIS_KIND_PACKAGE = 'PACKAGE';
  
  public const ANALYSIS_KIND_DEPLOYMENT = 'DEPLOYMENT';
  
  public const ANALYSIS_KIND_DISCOVERY = 'DISCOVERY';
  
  public const ANALYSIS_KIND_ATTESTATION = 'ATTESTATION';
  
  public const ANALYSIS_KIND_UPGRADE = 'UPGRADE';
  
  public const ANALYSIS_KIND_COMPLIANCE = 'COMPLIANCE';
  
  public const ANALYSIS_KIND_DSSE_ATTESTATION = 'DSSE_ATTESTATION';
  
  public const ANALYSIS_KIND_VULNERABILITY_ASSESSMENT = 'VULNERABILITY_ASSESSMENT';
  
  public const ANALYSIS_KIND_SBOM_REFERENCE = 'SBOM_REFERENCE';
  
  public const ANALYSIS_KIND_SECRET = 'SECRET';
  
  public $analysisKind;

  
  public function setAnalysisKind($analysisKind)
  {
    $this->analysisKind = $analysisKind;
  }
  
  public function getAnalysisKind()
  {
    return $this->analysisKind;
  }
}


class_alias(DiscoveryNote::class, 'Google_Service_ContainerAnalysis_DiscoveryNote');
