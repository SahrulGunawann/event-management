<?php


namespace Google\Service\ContainerAnalysis;

class Note extends \Google\Collection
{
  
  public const KIND_NOTE_KIND_UNSPECIFIED = 'NOTE_KIND_UNSPECIFIED';
  
  public const KIND_VULNERABILITY = 'VULNERABILITY';
  
  public const KIND_BUILD = 'BUILD';
  
  public const KIND_IMAGE = 'IMAGE';
  
  public const KIND_PACKAGE = 'PACKAGE';
  
  public const KIND_DEPLOYMENT = 'DEPLOYMENT';
  
  public const KIND_DISCOVERY = 'DISCOVERY';
  
  public const KIND_ATTESTATION = 'ATTESTATION';
  
  public const KIND_UPGRADE = 'UPGRADE';
  
  public const KIND_COMPLIANCE = 'COMPLIANCE';
  
  public const KIND_DSSE_ATTESTATION = 'DSSE_ATTESTATION';
  
  public const KIND_VULNERABILITY_ASSESSMENT = 'VULNERABILITY_ASSESSMENT';
  
  public const KIND_SBOM_REFERENCE = 'SBOM_REFERENCE';
  
  public const KIND_SECRET = 'SECRET';
  protected $collection_key = 'relatedUrl';
  protected $attestationType = AttestationNote::class;
  protected $attestationDataType = '';
  protected $buildType = BuildNote::class;
  protected $buildDataType = '';
  protected $complianceType = ComplianceNote::class;
  protected $complianceDataType = '';
  
  public $createTime;
  protected $deploymentType = DeploymentNote::class;
  protected $deploymentDataType = '';
  protected $discoveryType = DiscoveryNote::class;
  protected $discoveryDataType = '';
  protected $dsseAttestationType = DSSEAttestationNote::class;
  protected $dsseAttestationDataType = '';
  
  public $expirationTime;
  protected $imageType = ImageNote::class;
  protected $imageDataType = '';
  
  public $kind;
  
  public $longDescription;
  
  public $name;
  protected $packageType = PackageNote::class;
  protected $packageDataType = '';
  
  public $relatedNoteNames;
  protected $relatedUrlType = RelatedUrl::class;
  protected $relatedUrlDataType = 'array';
  protected $sbomReferenceType = SBOMReferenceNote::class;
  protected $sbomReferenceDataType = '';
  protected $secretType = SecretNote::class;
  protected $secretDataType = '';
  
  public $shortDescription;
  
  public $updateTime;
  protected $upgradeType = UpgradeNote::class;
  protected $upgradeDataType = '';
  protected $vulnerabilityType = VulnerabilityNote::class;
  protected $vulnerabilityDataType = '';
  protected $vulnerabilityAssessmentType = VulnerabilityAssessmentNote::class;
  protected $vulnerabilityAssessmentDataType = '';

  
  public function setAttestation(AttestationNote $attestation)
  {
    $this->attestation = $attestation;
  }
  
  public function getAttestation()
  {
    return $this->attestation;
  }
  
  public function setBuild(BuildNote $build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setCompliance(ComplianceNote $compliance)
  {
    $this->compliance = $compliance;
  }
  
  public function getCompliance()
  {
    return $this->compliance;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeployment(DeploymentNote $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setDiscovery(DiscoveryNote $discovery)
  {
    $this->discovery = $discovery;
  }
  
  public function getDiscovery()
  {
    return $this->discovery;
  }
  
  public function setDsseAttestation(DSSEAttestationNote $dsseAttestation)
  {
    $this->dsseAttestation = $dsseAttestation;
  }
  
  public function getDsseAttestation()
  {
    return $this->dsseAttestation;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setImage(ImageNote $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLongDescription($longDescription)
  {
    $this->longDescription = $longDescription;
  }
  
  public function getLongDescription()
  {
    return $this->longDescription;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPackage(PackageNote $package)
  {
    $this->package = $package;
  }
  
  public function getPackage()
  {
    return $this->package;
  }
  
  public function setRelatedNoteNames($relatedNoteNames)
  {
    $this->relatedNoteNames = $relatedNoteNames;
  }
  
  public function getRelatedNoteNames()
  {
    return $this->relatedNoteNames;
  }
  
  public function setRelatedUrl($relatedUrl)
  {
    $this->relatedUrl = $relatedUrl;
  }
  
  public function getRelatedUrl()
  {
    return $this->relatedUrl;
  }
  
  public function setSbomReference(SBOMReferenceNote $sbomReference)
  {
    $this->sbomReference = $sbomReference;
  }
  
  public function getSbomReference()
  {
    return $this->sbomReference;
  }
  
  public function setSecret(SecretNote $secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
  
  public function setShortDescription($shortDescription)
  {
    $this->shortDescription = $shortDescription;
  }
  
  public function getShortDescription()
  {
    return $this->shortDescription;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgrade(UpgradeNote $upgrade)
  {
    $this->upgrade = $upgrade;
  }
  
  public function getUpgrade()
  {
    return $this->upgrade;
  }
  
  public function setVulnerability(VulnerabilityNote $vulnerability)
  {
    $this->vulnerability = $vulnerability;
  }
  
  public function getVulnerability()
  {
    return $this->vulnerability;
  }
  
  public function setVulnerabilityAssessment(VulnerabilityAssessmentNote $vulnerabilityAssessment)
  {
    $this->vulnerabilityAssessment = $vulnerabilityAssessment;
  }
  
  public function getVulnerabilityAssessment()
  {
    return $this->vulnerabilityAssessment;
  }
}


class_alias(Note::class, 'Google_Service_ContainerAnalysis_Note');
