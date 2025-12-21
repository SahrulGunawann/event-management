<?php


namespace Google\Service\Dataform;

class CompilationResult extends \Google\Collection
{
  protected $collection_key = 'compilationErrors';
  protected $codeCompilationConfigType = CodeCompilationConfig::class;
  protected $codeCompilationConfigDataType = '';
  protected $compilationErrorsType = CompilationError::class;
  protected $compilationErrorsDataType = 'array';
  
  public $createTime;
  protected $dataEncryptionStateType = DataEncryptionState::class;
  protected $dataEncryptionStateDataType = '';
  
  public $dataformCoreVersion;
  
  public $gitCommitish;
  
  public $internalMetadata;
  
  public $name;
  protected $privateResourceMetadataType = PrivateResourceMetadata::class;
  protected $privateResourceMetadataDataType = '';
  
  public $releaseConfig;
  
  public $resolvedGitCommitSha;
  
  public $workspace;

  
  public function setCodeCompilationConfig(CodeCompilationConfig $codeCompilationConfig)
  {
    $this->codeCompilationConfig = $codeCompilationConfig;
  }
  
  public function getCodeCompilationConfig()
  {
    return $this->codeCompilationConfig;
  }
  
  public function setCompilationErrors($compilationErrors)
  {
    $this->compilationErrors = $compilationErrors;
  }
  
  public function getCompilationErrors()
  {
    return $this->compilationErrors;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataEncryptionState(DataEncryptionState $dataEncryptionState)
  {
    $this->dataEncryptionState = $dataEncryptionState;
  }
  
  public function getDataEncryptionState()
  {
    return $this->dataEncryptionState;
  }
  
  public function setDataformCoreVersion($dataformCoreVersion)
  {
    $this->dataformCoreVersion = $dataformCoreVersion;
  }
  
  public function getDataformCoreVersion()
  {
    return $this->dataformCoreVersion;
  }
  
  public function setGitCommitish($gitCommitish)
  {
    $this->gitCommitish = $gitCommitish;
  }
  
  public function getGitCommitish()
  {
    return $this->gitCommitish;
  }
  
  public function setInternalMetadata($internalMetadata)
  {
    $this->internalMetadata = $internalMetadata;
  }
  
  public function getInternalMetadata()
  {
    return $this->internalMetadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateResourceMetadata(PrivateResourceMetadata $privateResourceMetadata)
  {
    $this->privateResourceMetadata = $privateResourceMetadata;
  }
  
  public function getPrivateResourceMetadata()
  {
    return $this->privateResourceMetadata;
  }
  
  public function setReleaseConfig($releaseConfig)
  {
    $this->releaseConfig = $releaseConfig;
  }
  
  public function getReleaseConfig()
  {
    return $this->releaseConfig;
  }
  
  public function setResolvedGitCommitSha($resolvedGitCommitSha)
  {
    $this->resolvedGitCommitSha = $resolvedGitCommitSha;
  }
  
  public function getResolvedGitCommitSha()
  {
    return $this->resolvedGitCommitSha;
  }
  
  public function setWorkspace($workspace)
  {
    $this->workspace = $workspace;
  }
  
  public function getWorkspace()
  {
    return $this->workspace;
  }
}


class_alias(CompilationResult::class, 'Google_Service_Dataform_CompilationResult');
