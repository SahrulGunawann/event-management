<?php


namespace Google\Service\Firestore;

class PartitionQueryRequest extends \Google\Model
{
  
  public $pageSize;
  
  public $pageToken;
  
  public $partitionCount;
  
  public $readTime;
  protected $structuredQueryType = StructuredQuery::class;
  protected $structuredQueryDataType = '';

  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setPartitionCount($partitionCount)
  {
    $this->partitionCount = $partitionCount;
  }
  
  public function getPartitionCount()
  {
    return $this->partitionCount;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setStructuredQuery(StructuredQuery $structuredQuery)
  {
    $this->structuredQuery = $structuredQuery;
  }
  
  public function getStructuredQuery()
  {
    return $this->structuredQuery;
  }
}


class_alias(PartitionQueryRequest::class, 'Google_Service_Firestore_PartitionQueryRequest');
