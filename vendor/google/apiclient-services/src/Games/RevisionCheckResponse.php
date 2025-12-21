<?php


namespace Google\Service\Games;

class RevisionCheckResponse extends \Google\Model
{
  
  public const REVISION_STATUS_OK = 'OK';
  
  public const REVISION_STATUS_DEPRECATED = 'DEPRECATED';
  
  public const REVISION_STATUS_INVALID = 'INVALID';
  
  public $apiVersion;
  
  public $kind;
  
  public $revisionStatus;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRevisionStatus($revisionStatus)
  {
    $this->revisionStatus = $revisionStatus;
  }
  
  public function getRevisionStatus()
  {
    return $this->revisionStatus;
  }
}


class_alias(RevisionCheckResponse::class, 'Google_Service_Games_RevisionCheckResponse');
