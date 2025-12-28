<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaScmMetadata extends \Google\Model
{
  
  public $branch;
  protected $pullRequestType = GoogleChecksRepoScanV1alphaPullRequest::class;
  protected $pullRequestDataType = '';
  
  public $remoteUri;
  
  public $revisionId;

  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setPullRequest(GoogleChecksRepoScanV1alphaPullRequest $pullRequest)
  {
    $this->pullRequest = $pullRequest;
  }
  
  public function getPullRequest()
  {
    return $this->pullRequest;
  }
  
  public function setRemoteUri($remoteUri)
  {
    $this->remoteUri = $remoteUri;
  }
  
  public function getRemoteUri()
  {
    return $this->remoteUri;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(GoogleChecksRepoScanV1alphaScmMetadata::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaScmMetadata');
