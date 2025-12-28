<?php


namespace Google\Service\Dataform;

class CommitRepositoryChangesRequest extends \Google\Model
{
  protected $commitMetadataType = CommitMetadata::class;
  protected $commitMetadataDataType = '';
  protected $fileOperationsType = FileOperation::class;
  protected $fileOperationsDataType = 'map';
  
  public $requiredHeadCommitSha;

  
  public function setCommitMetadata(CommitMetadata $commitMetadata)
  {
    $this->commitMetadata = $commitMetadata;
  }
  
  public function getCommitMetadata()
  {
    return $this->commitMetadata;
  }
  
  public function setFileOperations($fileOperations)
  {
    $this->fileOperations = $fileOperations;
  }
  
  public function getFileOperations()
  {
    return $this->fileOperations;
  }
  
  public function setRequiredHeadCommitSha($requiredHeadCommitSha)
  {
    $this->requiredHeadCommitSha = $requiredHeadCommitSha;
  }
  
  public function getRequiredHeadCommitSha()
  {
    return $this->requiredHeadCommitSha;
  }
}


class_alias(CommitRepositoryChangesRequest::class, 'Google_Service_Dataform_CommitRepositoryChangesRequest');
