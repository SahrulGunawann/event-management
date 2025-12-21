<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaListRepoScansResponse extends \Google\Collection
{
  protected $collection_key = 'repoScans';
  
  public $nextPageToken;
  protected $repoScansType = GoogleChecksRepoScanV1alphaRepoScan::class;
  protected $repoScansDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRepoScans($repoScans)
  {
    $this->repoScans = $repoScans;
  }
  
  public function getRepoScans()
  {
    return $this->repoScans;
  }
}


class_alias(GoogleChecksRepoScanV1alphaListRepoScansResponse::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaListRepoScansResponse');
