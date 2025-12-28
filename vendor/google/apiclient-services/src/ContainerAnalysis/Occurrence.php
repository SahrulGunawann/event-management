<?php


namespace Google\Service\ContainerAnalysis;

class Occurrence extends \Google\Model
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
  protected $attestationType = AttestationOccurrence::class;
  protected $attestationDataType = '';
  protected $buildType = BuildOccurrence::class;
  protected $buildDataType = '';
  protected $complianceType = ComplianceOccurrence::class;
  protected $complianceDataType = '';
  
  public $createTime;
  protected $deploymentType = DeploymentOccurrence::class;
  protected $deploymentDataType = '';
  protected $discoveryType = DiscoveryOccurrence::class;
  protected $discoveryDataType = '';
  protected $dsseAttestationType = DSSEAttestationOccurrence::class;
  protected $dsseAttestationDataType = '';
  protected $envelopeType = Envelope::class;
  protected $envelopeDataType = '';
  protected $imageType = ImageOccurrence::class;
  protected $imageDataType = '';
  
  public $kind;
  
  public $name;
  
  public $noteName;
  protected $packageType = PackageOccurrence::class;
  protected $packageDataType = '';
  
  public $remediation;
  
  public $resourceUri;
  protected $sbomReferenceType = SBOMReferenceOccurrence::class;
  protected $sbomReferenceDataType = '';
  protected $secretType = SecretOccurrence::class;
  protected $secretDataType = '';
  
  public $updateTime;
  protected $upgradeType = UpgradeOccurrence::class;
  protected $upgradeDataType = '';
  protected $vulnerabilityType = VulnerabilityOccurrence::class;
  protected $vulnerabilityDataType = '';

  
  public function setAttestation(AttestationOccurrence $attestation)
  {
    $this->attestation = $attestation;
  }
  
  public function getAttestation()
  {
    return $this->attestation;
  }
  
  public function setBuild(BuildOccurrence $build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setCompliance(ComplianceOccurrence $compliance)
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
  
  public function setDeployment(DeploymentOccurrence $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setDiscovery(DiscoveryOccurrence $discovery)
  {
    $this->discovery = $discovery;
  }
  
  public function getDiscovery()
  {
    return $this->discovery;
  }
  
  public function setDsseAttestation(DSSEAttestationOccurrence $dsseAttestation)
  {
    $this->dsseAttestation = $dsseAttestation;
  }
  
  public function getDsseAttestation()
  {
    return $this->dsseAttestation;
  }
  
  public function setEnvelope(Envelope $envelope)
  {
    $this->envelope = $envelope;
  }
  
  public function getEnvelope()
  {
    return $this->envelope;
  }
  
  public function setImage(ImageOccurrence $image)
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNoteName($noteName)
  {
    $this->noteName = $noteName;
  }
  
  public function getNoteName()
  {
    return $this->noteName;
  }
  
  public function setPackage(PackageOccurrence $package)
  {
    $this->package = $package;
  }
  
  public function getPackage()
  {
    return $this->package;
  }
  
  public function setRemediation($remediation)
  {
    $this->remediation = $remediation;
  }
  
  public function getRemediation()
  {
    return $this->remediation;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setSbomReference(SBOMReferenceOccurrence $sbomReference)
  {
    $this->sbomReference = $sbomReference;
  }
  
  public function getSbomReference()
  {
    return $this->sbomReference;
  }
  
  public function setSecret(SecretOccurrence $secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgrade(UpgradeOccurrence $upgrade)
  {
    $this->upgrade = $upgrade;
  }
  
  public function getUpgrade()
  {
    return $this->upgrade;
  }
  
  public function setVulnerability(VulnerabilityOccurrence $vulnerability)
  {
    $this->vulnerability = $vulnerability;
  }
  
  public function getVulnerability()
  {
    return $this->vulnerability;
  }
}


class_alias(Occurrence::class, 'Google_Service_ContainerAnalysis_Occurrence');
