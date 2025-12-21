<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaPullRequest extends \Google\Model
{
  
  public $baseBranch;
  
  public $prNumber;

  
  public function setBaseBranch($baseBranch)
  {
    $this->baseBranch = $baseBranch;
  }
  
  public function getBaseBranch()
  {
    return $this->baseBranch;
  }
  
  public function setPrNumber($prNumber)
  {
    $this->prNumber = $prNumber;
  }
  
  public function getPrNumber()
  {
    return $this->prNumber;
  }
}


class_alias(GoogleChecksRepoScanV1alphaPullRequest::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaPullRequest');
