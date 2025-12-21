<?php


namespace Google\Service\DataTransfer;

class ApplicationsListResponse extends \Google\Collection
{
  protected $collection_key = 'applications';
  protected $applicationsType = Application::class;
  protected $applicationsDataType = 'array';
  
  public $etag;
  
  public $kind;
  
  public $nextPageToken;

  
  public function setApplications($applications)
  {
    $this->applications = $applications;
  }
  
  public function getApplications()
  {
    return $this->applications;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ApplicationsListResponse::class, 'Google_Service_DataTransfer_ApplicationsListResponse');
