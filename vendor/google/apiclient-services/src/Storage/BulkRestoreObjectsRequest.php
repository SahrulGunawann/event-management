<?php


namespace Google\Service\Storage;

class BulkRestoreObjectsRequest extends \Google\Collection
{
  protected $collection_key = 'matchGlobs';
  
  public $allowOverwrite;
  
  public $copySourceAcl;
  
  public $createdAfterTime;
  
  public $createdBeforeTime;
  
  public $matchGlobs;
  
  public $softDeletedAfterTime;
  
  public $softDeletedBeforeTime;

  
  public function setAllowOverwrite($allowOverwrite)
  {
    $this->allowOverwrite = $allowOverwrite;
  }
  
  public function getAllowOverwrite()
  {
    return $this->allowOverwrite;
  }
  
  public function setCopySourceAcl($copySourceAcl)
  {
    $this->copySourceAcl = $copySourceAcl;
  }
  
  public function getCopySourceAcl()
  {
    return $this->copySourceAcl;
  }
  
  public function setCreatedAfterTime($createdAfterTime)
  {
    $this->createdAfterTime = $createdAfterTime;
  }
  
  public function getCreatedAfterTime()
  {
    return $this->createdAfterTime;
  }
  
  public function setCreatedBeforeTime($createdBeforeTime)
  {
    $this->createdBeforeTime = $createdBeforeTime;
  }
  
  public function getCreatedBeforeTime()
  {
    return $this->createdBeforeTime;
  }
  
  public function setMatchGlobs($matchGlobs)
  {
    $this->matchGlobs = $matchGlobs;
  }
  
  public function getMatchGlobs()
  {
    return $this->matchGlobs;
  }
  
  public function setSoftDeletedAfterTime($softDeletedAfterTime)
  {
    $this->softDeletedAfterTime = $softDeletedAfterTime;
  }
  
  public function getSoftDeletedAfterTime()
  {
    return $this->softDeletedAfterTime;
  }
  
  public function setSoftDeletedBeforeTime($softDeletedBeforeTime)
  {
    $this->softDeletedBeforeTime = $softDeletedBeforeTime;
  }
  
  public function getSoftDeletedBeforeTime()
  {
    return $this->softDeletedBeforeTime;
  }
}


class_alias(BulkRestoreObjectsRequest::class, 'Google_Service_Storage_BulkRestoreObjectsRequest');
