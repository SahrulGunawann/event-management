<?php


namespace Google\Service\CloudSearch;

class PushItem extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_MODIFIED = 'MODIFIED';
  
  public const TYPE_NOT_MODIFIED = 'NOT_MODIFIED';
  
  public const TYPE_REPOSITORY_ERROR = 'REPOSITORY_ERROR';
  
  public const TYPE_REQUEUE = 'REQUEUE';
  
  public $contentHash;
  
  public $metadataHash;
  
  public $payload;
  
  public $queue;
  protected $repositoryErrorType = RepositoryError::class;
  protected $repositoryErrorDataType = '';
  
  public $structuredDataHash;
  
  public $type;

  
  public function setContentHash($contentHash)
  {
    $this->contentHash = $contentHash;
  }
  
  public function getContentHash()
  {
    return $this->contentHash;
  }
  
  public function setMetadataHash($metadataHash)
  {
    $this->metadataHash = $metadataHash;
  }
  
  public function getMetadataHash()
  {
    return $this->metadataHash;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setQueue($queue)
  {
    $this->queue = $queue;
  }
  
  public function getQueue()
  {
    return $this->queue;
  }
  
  public function setRepositoryError(RepositoryError $repositoryError)
  {
    $this->repositoryError = $repositoryError;
  }
  
  public function getRepositoryError()
  {
    return $this->repositoryError;
  }
  
  public function setStructuredDataHash($structuredDataHash)
  {
    $this->structuredDataHash = $structuredDataHash;
  }
  
  public function getStructuredDataHash()
  {
    return $this->structuredDataHash;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PushItem::class, 'Google_Service_CloudSearch_PushItem');
