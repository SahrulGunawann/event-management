<?php


namespace Google\Service\ArtifactRegistry;

class Repository extends \Google\Model
{
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_DOCKER = 'DOCKER';
  
  public const FORMAT_MAVEN = 'MAVEN';
  
  public const FORMAT_NPM = 'NPM';
  
  public const FORMAT_APT = 'APT';
  
  public const FORMAT_YUM = 'YUM';
  
  public const FORMAT_GOOGET = 'GOOGET';
  
  public const FORMAT_PYTHON = 'PYTHON';
  
  public const FORMAT_KFP = 'KFP';
  
  public const FORMAT_GO = 'GO';
  
  public const FORMAT_GENERIC = 'GENERIC';
  
  public const FORMAT_RUBY = 'RUBY';
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_STANDARD_REPOSITORY = 'STANDARD_REPOSITORY';
  
  public const MODE_VIRTUAL_REPOSITORY = 'VIRTUAL_REPOSITORY';
  
  public const MODE_REMOTE_REPOSITORY = 'REMOTE_REPOSITORY';
  
  public const MODE_AOSS_REPOSITORY = 'AOSS_REPOSITORY';
  
  public const MODE_ASSURED_OSS_REPOSITORY = 'ASSURED_OSS_REPOSITORY';
  protected $cleanupPoliciesType = CleanupPolicy::class;
  protected $cleanupPoliciesDataType = 'map';
  
  public $cleanupPolicyDryRun;
  
  public $createTime;
  
  public $description;
  
  public $disallowUnspecifiedMode;
  protected $dockerConfigType = DockerRepositoryConfig::class;
  protected $dockerConfigDataType = '';
  
  public $format;
  
  public $kmsKeyName;
  
  public $labels;
  protected $mavenConfigType = MavenRepositoryConfig::class;
  protected $mavenConfigDataType = '';
  
  public $mode;
  
  public $name;
  
  public $registryUri;
  protected $remoteRepositoryConfigType = RemoteRepositoryConfig::class;
  protected $remoteRepositoryConfigDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $sizeBytes;
  
  public $updateTime;
  protected $virtualRepositoryConfigType = VirtualRepositoryConfig::class;
  protected $virtualRepositoryConfigDataType = '';
  protected $vulnerabilityScanningConfigType = VulnerabilityScanningConfig::class;
  protected $vulnerabilityScanningConfigDataType = '';

  
  public function setCleanupPolicies($cleanupPolicies)
  {
    $this->cleanupPolicies = $cleanupPolicies;
  }
  
  public function getCleanupPolicies()
  {
    return $this->cleanupPolicies;
  }
  
  public function setCleanupPolicyDryRun($cleanupPolicyDryRun)
  {
    $this->cleanupPolicyDryRun = $cleanupPolicyDryRun;
  }
  
  public function getCleanupPolicyDryRun()
  {
    return $this->cleanupPolicyDryRun;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisallowUnspecifiedMode($disallowUnspecifiedMode)
  {
    $this->disallowUnspecifiedMode = $disallowUnspecifiedMode;
  }
  
  public function getDisallowUnspecifiedMode()
  {
    return $this->disallowUnspecifiedMode;
  }
  
  public function setDockerConfig(DockerRepositoryConfig $dockerConfig)
  {
    $this->dockerConfig = $dockerConfig;
  }
  
  public function getDockerConfig()
  {
    return $this->dockerConfig;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMavenConfig(MavenRepositoryConfig $mavenConfig)
  {
    $this->mavenConfig = $mavenConfig;
  }
  
  public function getMavenConfig()
  {
    return $this->mavenConfig;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegistryUri($registryUri)
  {
    $this->registryUri = $registryUri;
  }
  
  public function getRegistryUri()
  {
    return $this->registryUri;
  }
  
  public function setRemoteRepositoryConfig(RemoteRepositoryConfig $remoteRepositoryConfig)
  {
    $this->remoteRepositoryConfig = $remoteRepositoryConfig;
  }
  
  public function getRemoteRepositoryConfig()
  {
    return $this->remoteRepositoryConfig;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVirtualRepositoryConfig(VirtualRepositoryConfig $virtualRepositoryConfig)
  {
    $this->virtualRepositoryConfig = $virtualRepositoryConfig;
  }
  
  public function getVirtualRepositoryConfig()
  {
    return $this->virtualRepositoryConfig;
  }
  
  public function setVulnerabilityScanningConfig(VulnerabilityScanningConfig $vulnerabilityScanningConfig)
  {
    $this->vulnerabilityScanningConfig = $vulnerabilityScanningConfig;
  }
  
  public function getVulnerabilityScanningConfig()
  {
    return $this->vulnerabilityScanningConfig;
  }
}


class_alias(Repository::class, 'Google_Service_ArtifactRegistry_Repository');
